<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Budget;
use App\Models\FiscalYear;
use App\Models\Direction;
use App\Models\Division;
use App\Models\Program;
use App\Models\SubProgram;
use App\Models\Activity;
use App\Models\FundingSource;
use App\Models\BudgetCategory;
use App\Models\BudgetRubric;
use App\Models\BudgetSubRubric;
use App\Models\ImplementationLocation;
use App\Models\AuditLog;
use App\Models\TransactionLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportController extends Controller
{
    public function show()
    {
        $fiscalYears = FiscalYear::orderBy('year', 'desc')->get();
        return view('budgets.import', compact('fiscalYears'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'fiscal_year_id' => 'required|exists:fiscal_years,id',
            'file' => 'required|file|mimes:xlsx,xls|max:51200',
        ], [
            'file.required' => 'Favor hili file Excel atu importa.',
            'file.mimes' => 'File tenke iha formatu .xlsx ka .xls',
        ]);

        $file = $request->file('file');
        $fiscalYearId = $request->fiscal_year_id;

        try {
            $reader = IOFactory::createReaderForFile($file->getPathname());
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($file->getPathname());
        } catch (\Exception $e) {
            return back()->with('error', 'Erru bainhira loke file Excel: ' . $e->getMessage());
        }

        $sheet = $spreadsheet->getSheetByName('INPUT_DATA') ?? $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        if (count($rows) < 2) {
            return back()->with('error', 'Planilha Excel mamuk ka laiha dadus liña.');
        }

        // Cache master data
        $directions = Direction::all()->keyBy('code');
        $divisions = Division::all()->keyBy('code');
        $programs = Program::all()->keyBy('code');
        $subPrograms = SubProgram::all()->keyBy('code');
        $activities = Activity::all()->keyBy('code');
        $fundingSources = FundingSource::all()->keyBy('code');
        $categories = BudgetCategory::all()->keyBy('code');
        $rubrics = BudgetRubric::all()->keyBy('code');
        $subRubrics = BudgetSubRubric::all()->keyBy('code');
        $locations = ImplementationLocation::all()->keyBy('code');

        $splitCodeName = function($str) {
            $str = trim((string)$str);
            if (strpos($str, ':') !== false) {
                $parts = explode(':', $str, 2);
                return [trim($parts[0]), trim($parts[1]), $str];
            }
            if (strpos($str, ';') !== false) {
                $parts = explode(';', $str, 2);
                return [trim($parts[0]), trim($parts[1]), $str];
            }
            return [$str, $str, $str];
        };

        $importedCount = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            for ($r = 1; $r < count($rows); $r++) {
                $row = $rows[$r];
                $no = trim((string)($row[0] ?? ''));
                if (!$no || !is_numeric($no)) continue;

                $dirVal = trim((string)($row[1] ?? ''));
                $divVal = trim((string)($row[2] ?? ''));
                if (!$dirVal || !$divVal) {
                    $errors[] = "Linha {$r} (NO {$no}): Diresaun ka Divizaun mamuk.";
                    continue;
                }

                [$dCode] = $splitCodeName($dirVal);
                [$divCode] = $splitCodeName($divVal);
                [$pCode] = $splitCodeName($row[3] ?? '');
                [$spCode] = $splitCodeName($row[4] ?? '');
                [$aCode] = $splitCodeName($row[5] ?? '');
                [$fCode] = $splitCodeName($row[6] ?? '');
                [$cCode] = $splitCodeName($row[7] ?? '');
                [$rCode] = $splitCodeName($row[8] ?? '');
                [$srCode] = $splitCodeName($row[9] ?? '');
                [$lCode] = $splitCodeName($row[10] ?? '');

                $direction = $directions[$dCode] ?? null;
                if (!$direction) {
                    $errors[] = "Linha {$r}: Kódigu Diresaun '{$dCode}' la eziste iha master data.";
                    continue;
                }

                $division = $divisions[$divCode] ?? null;
                if (!$division) {
                    // Create division on the fly under direction
                    [$divCode, $divName, $divFull] = $splitCodeName($divVal);
                    $division = Division::firstOrCreate(
                        ['code' => $divCode],
                        ['direction_id' => $direction->id, 'name' => $divName, 'full_name' => $divFull]
                    );
                    $divisions[$divCode] = $division;
                }

                $program = $programs[$pCode] ?? null;
                $subProgram = $subPrograms[$spCode] ?? null;
                $activity = $activities[$aCode] ?? null;
                $funding = $fundingSources[$fCode] ?? null;
                $category = $categories[$cCode] ?? null;
                $rubric = $rubrics[$rCode] ?? null;
                $subRubric = $subRubrics[$srCode] ?? null;
                $location = $locations[$lCode] ?? ImplementationLocation::first();

                // Values
                $dotOrig = (float)($row[11] ?? 0);
                $virement = (float)($row[12] ?? 0);
                $rativikativu = (float)($row[13] ?? 0);
                $dotFinal = (float)($row[14] ?? ($dotOrig + $virement + $rativikativu));
                $obligasaun = (float)($row[15] ?? 0);
                $komprimisu = (float)($row[16] ?? 0);
                $gasta = (float)($row[17] ?? 0);
                $gastuActual = (float)($row[18] ?? ($komprimisu + $gasta + $obligasaun));
                $osanRestu = (float)($row[19] ?? ($dotFinal - $gastuActual));

                $quarterly = trim((string)($row[20] ?? ''));
                $prosesuRate = isset($row[21]) && is_numeric($row[21]) ? (float)$row[21] : 0.0000;
                $notes = trim((string)($row[23] ?? ''));
                $actionPlan = trim((string)($row[24] ?? ''));
                $status = trim((string)($row[25] ?? 'APROVADO'));
                $regDate = !empty($row[26]) ? date('Y-m-d', strtotime((string)$row[26])) : now()->toDateString();

                // Calculate color badge
                $rate = $dotFinal > 0 ? ($gastuActual / $dotFinal) : 0;
                if ($rate > 1.0) $perfColor = 'Roxo';
                elseif ($rate > 0.75) $perfColor = 'Castanho';
                elseif ($rate > 0.50) $perfColor = 'Verde';
                elseif ($rate > 0.15) $perfColor = 'Amarelo';
                else $perfColor = 'Vermelho';

                $budget = Budget::updateOrCreate(
                    [
                        'fiscal_year_id' => $fiscalYearId,
                        'excel_no' => (int)$no,
                    ],
                    [
                        'direction_id' => $direction->id,
                        'division_id' => $division->id,
                        'program_id' => $program ? $program->id : null,
                        'sub_program_id' => $subProgram ? $subProgram->id : null,
                        'activity_id' => $activity ? $activity->id : null,
                        'funding_source_id' => $funding ? $funding->id : null,
                        'budget_category_id' => $category ? $category->id : null,
                        'budget_rubric_id' => $rubric ? $rubric->id : null,
                        'budget_sub_rubric_id' => $subRubric ? $subRubric->id : null,
                        'implementation_location_id' => $location ? $location->id : 1,

                        'original_allocation' => $dotOrig,
                        'virement' => $virement,
                        'rectification' => $rativikativu,
                        'final_allocation' => $dotFinal,
                        'obligation' => $obligasaun,
                        'commitment' => $komprimisu,
                        'paid_expenditure' => $gasta,
                        'actual_expenditure' => $gastuActual,
                        'remaining_budget' => $osanRestu,

                        'quarterly_achievement' => $quarterly ?: null,
                        'execution_rate' => $prosesuRate ?: $rate,
                        'performance_status' => $perfColor,
                        'execution_notes' => $notes ?: null,
                        'action_plan' => $actionPlan ?: null,
                        'status' => $status ?: 'APROVADO',
                        'registration_date' => $regDate,
                        'updated_by' => Auth::id(),
                    ]
                );

                // Sync Komprimisu, Obligasaun & Gasta/Pagamentu sub-records
                $budget->syncFinancialSubRecords(Auth::id(), 'Importasaun Excel (Linha ' . $no . ')', $regDate);

                $importedCount++;
            }

            if (!empty($errors) && $importedCount === 0) {
                DB::rollBack();
                return back()->with('import_errors', $errors)->with('error', 'Importasaun falla tamba dadus la válidu.');
            }

            // Log import event
            AuditLog::create([
                'table_name' => 'budgets',
                'record_id' => 0,
                'action' => 'IMPORT_EXCEL',
                'column_name' => 'batch',
                'old_value' => null,
                'new_value' => "Total liña {$importedCount}",
                'reason' => 'Import dadus liña orsamentu husi file: ' . $file->getClientOriginalName(),
                'ip_address' => $request->ip(),
                'user_id' => Auth::id(),
            ]);

            DB::commit();
            return redirect()->route('budgets.index', ['fiscal_year_id' => $fiscalYearId])
                ->with('success', "Susesu importa {$importedCount} liña orsamentu!")
                ->with('import_errors', $errors);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erru la esperadu durante importasaun: ' . $e->getMessage());
        }
    }
}
