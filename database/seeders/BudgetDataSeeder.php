<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use PhpOffice\PhpSpreadsheet\IOFactory;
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
use App\Models\Budget;
use App\Models\Commitment;
use App\Models\Obligation;
use App\Models\Expenditure;
use App\Models\TransactionLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class BudgetDataSeeder extends Seeder
{
    public function run(): void
    {
        $filePath = base_path('orcamentos.xlsx');
        if (!file_exists($filePath)) {
            $this->command->error("File orcamentos.xlsx la hetan.");
            return;
        }

        $superadmin = User::first();
        $fiscalYear = FiscalYear::where('year', 2026)->first() ?? FiscalYear::first();

        $reader = IOFactory::createReaderForFile($filePath);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($filePath);

        $sheet = $spreadsheet->getSheetByName('INPUT_DATA');
        if (!$sheet) {
            $this->command->error("Sheet INPUT_DATA la hetan.");
            return;
        }

        $splitCodeName = function($str) {
            $str = trim((string)$str);
            if (strpos($str, ':') !== false) {
                $parts = explode(':', $str, 2);
                return [trim($parts[0]), trim($parts[1]), $str];
            }
            return [$str, $str, $str];
        };

        // Cache lookup maps for high performance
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

        $rows = $sheet->toArray();
        $totalImported = 0;

        DB::beginTransaction();
        try {
            for ($r = 1; $r < count($rows); $r++) {
                $row = $rows[$r];
                $no = trim((string)($row[0] ?? ''));
                if (!$no || !is_numeric($no)) continue;

                $dirVal = trim((string)($row[1] ?? ''));
                $divVal = trim((string)($row[2] ?? ''));
                $progVal = trim((string)($row[3] ?? ''));
                $subProgVal = trim((string)($row[4] ?? ''));
                $actVal = trim((string)($row[5] ?? ''));
                $fonteVal = trim((string)($row[6] ?? ''));
                $catVal = trim((string)($row[7] ?? ''));
                $rubVal = trim((string)($row[8] ?? ''));
                $subRubVal = trim((string)($row[9] ?? ''));
                $lokalVal = trim((string)($row[10] ?? ''));

                // Amounts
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
                $performance = trim((string)($row[22] ?? ''));
                $notes = trim((string)($row[23] ?? ''));
                $actionPlan = trim((string)($row[24] ?? ''));
                $status = trim((string)($row[25] ?? 'APROVADO'));
                $regDate = !empty($row[26]) ? date('Y-m-d', strtotime((string)$row[26])) : '2026-09-30';

                // Resolve IDs
                [$dCode] = $splitCodeName($dirVal);
                [$divCode] = $splitCodeName($divVal);
                [$pCode] = $splitCodeName($progVal);
                [$spCode] = $splitCodeName($subProgVal);
                [$aCode] = $splitCodeName($actVal);
                [$fCode] = $splitCodeName($fonteVal);
                [$cCode] = $splitCodeName($catVal);
                [$rCode] = $splitCodeName($rubVal);
                [$srCode] = $splitCodeName($subRubVal);
                [$lCode] = $splitCodeName($lokalVal);

                $direction = $directions[$dCode] ?? Direction::first();
                $division = $divisions[$divCode] ?? Division::where('direction_id', $direction->id)->first();
                
                // If division doesn't exist, create it
                if (!$division && $divCode) {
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

                // Compute standard performance color
                $rate = $dotFinal > 0 ? ($gastuActual / $dotFinal) : 0;
                if ($rate > 1.0) $perfColor = 'Roxo';
                elseif ($rate > 0.75) $perfColor = 'Castanho';
                elseif ($rate > 0.50) $perfColor = 'Verde';
                elseif ($rate > 0.15) $perfColor = 'Amarelo';
                else $perfColor = 'Vermelho';

                $budget = Budget::create([
                    'excel_no' => (int)$no,
                    'fiscal_year_id' => $fiscalYear->id,
                    'direction_id' => $direction->id,
                    'division_id' => $division ? $division->id : 1,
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
                    'created_by' => $superadmin ? $superadmin->id : null,
                ]);

                // Create Transaction Log for initial import
                TransactionLog::create([
                    'budget_id' => $budget->id,
                    'transaction_type' => 'ALLOCATION',
                    'reference_type' => 'App\Models\Budget',
                    'reference_id' => $budget->id,
                    'amount_before' => 0.00,
                    'amount_change' => $dotFinal,
                    'amount_after' => $dotFinal,
                    'notes' => 'Importasaun inisiál husi orcamentos.xlsx (Linha ' . $no . ')',
                    'user_id' => $superadmin ? $superadmin->id : null,
                ]);

                // If commitment exists, create Commitment record
                if ($komprimisu > 0) {
                    Commitment::create([
                        'budget_id' => $budget->id,
                        'commitment_number' => 'CPV-' . str_pad($budget->id, 5, '0', STR_PAD_LEFT),
                        'cpv_reference' => 'CPV/2026/' . str_pad($budget->id, 4, '0', STR_PAD_LEFT),
                        'amount' => $komprimisu,
                        'commitment_date' => $regDate,
                        'description' => 'Komprimisu orsamentu husi importasaun inisiál',
                        'status' => 'APPROVED',
                        'created_by' => $superadmin ? $superadmin->id : 1,
                    ]);
                }

                // If obligation exists, create Obligation record
                if ($obligasaun > 0) {
                    Obligation::create([
                        'budget_id' => $budget->id,
                        'obligation_number' => 'OBL-' . str_pad($budget->id, 5, '0', STR_PAD_LEFT),
                        'contract_reference' => 'CT/2026/' . str_pad($budget->id, 4, '0', STR_PAD_LEFT),
                        'amount' => $obligasaun,
                        'obligation_date' => $regDate,
                        'description' => 'Obligasaun orsamentu husi importasaun inisiál',
                        'status' => 'APPROVED',
                        'created_by' => $superadmin ? $superadmin->id : 1,
                    ]);
                }

                // If expenditure (gasta) exists, create Expenditure record
                if ($gasta != 0) {
                    Expenditure::create([
                        'budget_id' => $budget->id,
                        'voucher_number' => 'VCH-' . str_pad($budget->id, 5, '0', STR_PAD_LEFT),
                        'payment_type' => $gasta < 0 ? 'DEDUCTION' : 'NORMAL',
                        'amount' => $gasta,
                        'payment_date' => $regDate,
                        'description' => 'Gasta / Pagamentu husi importasaun inisiál (Linha ' . $no . ')',
                        'payment_method' => 'BANK_TRANSFER',
                        'status' => 'PAID',
                        'created_by' => $superadmin ? $superadmin->id : 1,
                    ]);
                }

                $totalImported++;
            }

            DB::commit();
            $this->command->info("Susesu importa {$totalImported} dadus orsamentu husi INPUT_DATA.");
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error("Erru durante importasaun: " . $e->getMessage() . " iha linha " . ($r ?? 'deskoñesidu'));
            throw $e;
        }
    }
}
