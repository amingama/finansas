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
use App\Models\TransactionLog;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Barryvdh\DomPDF\Facade\Pdf;

class BudgetController extends Controller
{
    public function index(Request $request)
    {
        $currentYear = FiscalYear::where('is_current', true)->first() ?? FiscalYear::first();
        $selectedYearId = $request->input('fiscal_year_id', $currentYear ? $currentYear->id : null);

        $query = Budget::with([
            'direction', 'division', 'program', 'subProgram', 
            'activity', 'fundingSource', 'budgetCategory', 
            'budgetRubric', 'budgetSubRubric', 'implementationLocation'
        ]);

        if ($selectedYearId) {
            $query->where('fiscal_year_id', $selectedYearId);
        }

        // Search & Filters
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function($q) use ($s) {
                $q->where('excel_no', 'like', "%{$s}%")
                  ->orWhere('execution_notes', 'like', "%{$s}%")
                  ->orWhere('action_plan', 'like', "%{$s}%")
                  ->orWhereHas('direction', fn($sq) => $sq->where('full_name', 'like', "%{$s}%"))
                  ->orWhereHas('division', fn($sq) => $sq->where('full_name', 'like', "%{$s}%"))
                  ->orWhereHas('activity', fn($sq) => $sq->where('full_name', 'like', "%{$s}%"))
                  ->orWhereHas('budgetSubRubric', fn($sq) => $sq->where('full_name', 'like', "%{$s}%"));
            });
        }

        if ($request->filled('direction_id')) {
            $query->where('budgets.direction_id', $request->direction_id);
        }
        if ($request->filled('division_id')) {
            $query->where('budgets.division_id', $request->division_id);
        }
        if ($request->filled('program_id')) {
            $query->where('budgets.program_id', $request->program_id);
        }
        if ($request->filled('sub_program_id')) {
            $query->where('budgets.sub_program_id', $request->sub_program_id);
        }
        if ($request->filled('activity_id')) {
            $query->where('budgets.activity_id', $request->activity_id);
        }
        if ($request->filled('budget_category_id')) {
            $query->where('budgets.budget_category_id', $request->budget_category_id);
        }
        if ($request->filled('status')) {
            $query->where('budgets.status', $request->status);
        }
        if ($request->filled('performance_status')) {
            $query->where('budgets.performance_status', $request->performance_status);
        }

        // Organization restriction for regular user role
        $user = Auth::user();
        if ($user && $user->isUser()) {
            if ($user->division_id) {
                $query->where('budgets.division_id', $user->division_id);
            } elseif ($user->direction_id) {
                $query->where('budgets.direction_id', $user->direction_id);
            }
        }

        $perPage = (int)$request->input('per_page', 25);
        $summaryQuery = clone $query;
        $budgets = $query->withCount(['commitments', 'obligations', 'expenditures'])
            ->orderBy('excel_no', 'asc')
            ->paginate($perPage)
            ->withQueryString();

        // Calculate summary for active filter (strictly clear columns so no non-aggregate columns exist)
        $summaryBase = $summaryQuery->reorder()->offset(null)->limit(null)->toBase();
        $summaryBase->columns = null; // Explicitly wipe out any select columns to satisfy MySQL ONLY_FULL_GROUP_BY
        $summary = $summaryBase->selectRaw('
            COALESCE(SUM(original_allocation), 0) as sum_original,
            COALESCE(SUM(virement), 0) as sum_virement,
            COALESCE(SUM(rectification), 0) as sum_rectification,
            COALESCE(SUM(final_allocation), 0) as sum_final,
            COALESCE(SUM(obligation), 0) as sum_obligation,
            COALESCE(SUM(commitment), 0) as sum_commitment,
            COALESCE(SUM(paid_expenditure), 0) as sum_paid,
            COALESCE(SUM(actual_expenditure), 0) as sum_actual,
            COALESCE(SUM(remaining_budget), 0) as sum_remaining
        ')->first();

        // Master lists for filters and modal inputs
        $fiscalYears = FiscalYear::orderBy('year', 'desc')->get();
        $directions = Direction::where('is_active', true)->orderBy('code')->get();
        $divisions = Division::where('is_active', true)->orderBy('code')->get();
        $filterDivisions = $request->filled('direction_id') 
            ? Division::where('direction_id', $request->direction_id)->where('is_active', true)->orderBy('code')->get()
            : collect();
        $programs = Program::where('is_active', true)->orderBy('code')->get();
        $filterSubPrograms = $request->filled('program_id')
            ? SubProgram::where('program_id', $request->program_id)->where('is_active', true)->orderBy('code')->get()
            : collect();
        $fundingSources = FundingSource::where('is_active', true)->orderBy('code')->get();
        $categories = BudgetCategory::where('is_active', true)->orderBy('code')->get();
        $locations = ImplementationLocation::where('is_active', true)->orderBy('code')->get();

        // Scoping for User modal creation/edition
        if ($user && $user->isUser() && $user->direction_id) {
            $modalDirections = Direction::where('id', $user->direction_id)->where('is_active', true)->get();
        } else {
            $modalDirections = $directions;
        }

        return view('budgets.index', compact(
            'budgets',
            'summary',
            'fiscalYears',
            'selectedYearId',
            'directions',
            'modalDirections',
            'divisions',
            'filterDivisions',
            'programs',
            'filterSubPrograms',
            'fundingSources',
            'categories',
            'locations'
        ));
    }

    public function show($id)
    {
        $budget = Budget::with([
            'fiscalYear', 'direction', 'division', 'program', 'subProgram',
            'activity', 'fundingSource', 'budgetCategory', 'budgetRubric',
            'budgetSubRubric', 'implementationLocation',
            'commitments' => fn($q) => $q->orderBy('id', 'desc'),
            'obligations' => fn($q) => $q->orderBy('id', 'desc'),
            'expenditures' => fn($q) => $q->orderBy('id', 'desc'),
            'adjustments' => fn($q) => $q->orderBy('id', 'desc'),
            'transactionLogs' => fn($q) => $q->with('user')->orderBy('id', 'desc'),
            'creator', 'updater'
        ])->findOrFail($id);

        $auditLogs = AuditLog::where('table_name', 'budgets')
            ->where('record_id', $budget->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        $directions = Direction::where('is_active', true)->orderBy('code')->get();
        $divisions = Division::where('direction_id', $budget->direction_id)->where('is_active', true)->orderBy('code')->get();
        $programs = Program::where('is_active', true)->orderBy('code')->get();
        $subPrograms = $budget->program_id ? SubProgram::where('program_id', $budget->program_id)->where('is_active', true)->orderBy('code')->get() : collect();
        $activities = $budget->sub_program_id ? Activity::where('sub_program_id', $budget->sub_program_id)->where('is_active', true)->orderBy('code')->get() : collect();
        $categories = BudgetCategory::where('is_active', true)->orderBy('code')->get();
        $rubrics = $budget->budget_category_id ? BudgetRubric::where('budget_category_id', $budget->budget_category_id)->where('is_active', true)->orderBy('code')->get() : collect();
        $subRubrics = $budget->budget_rubric_id ? BudgetSubRubric::where('budget_rubric_id', $budget->budget_rubric_id)->where('is_active', true)->orderBy('code')->get() : collect();
        $fundingSources = FundingSource::where('is_active', true)->orderBy('code')->get();
        $locations = ImplementationLocation::where('is_active', true)->orderBy('code')->get();

        $user = Auth::user();
        if ($user && $user->isUser() && $user->direction_id) {
            $modalDirections = Direction::where('id', $user->direction_id)->where('is_active', true)->get();
        } else {
            $modalDirections = $directions;
        }

        return view('budgets.show', compact(
            'budget', 'auditLogs', 'directions', 'modalDirections', 'divisions', 'programs',
            'subPrograms', 'activities', 'categories', 'rubrics', 'subRubrics',
            'fundingSources', 'locations'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fiscal_year_id' => 'required|exists:fiscal_years,id',
            'direction_id' => 'required|exists:directions,id',
            'division_id' => 'required|exists:divisions,id',
            'program_id' => 'nullable|exists:programs,id',
            'sub_program_id' => 'nullable|exists:sub_programs,id',
            'activity_id' => 'nullable|exists:activities,id',
            'funding_source_id' => 'nullable|exists:funding_sources,id',
            'budget_category_id' => 'nullable|exists:budget_categories,id',
            'budget_rubric_id' => 'nullable|exists:budget_rubrics,id',
            'budget_sub_rubric_id' => 'nullable|exists:budget_sub_rubrics,id',
            'implementation_location_id' => 'nullable|exists:implementation_locations,id',
            'original_allocation' => 'required|numeric|min:0',
            'virement' => 'nullable|numeric',
            'rectification' => 'nullable|numeric',
            'obligation' => 'nullable|numeric|min:0',
            'commitment' => 'nullable|numeric|min:0',
            'paid_expenditure' => 'nullable|numeric',
            'quarterly_achievement' => 'nullable|string|max:100',
            'execution_notes' => 'nullable|string',
            'action_plan' => 'nullable|string',
            'status' => 'required|string|in:APROVADO,PENDING,DRAFT,LOCKED',
            'registration_date' => 'nullable|date',
        ]);

        // Security check: restrict regular users to their assigned department / division
        $currentUser = Auth::user();
        if ($currentUser && $currentUser->isUser()) {
            if ($currentUser->direction_id && (int)$request->direction_id !== (int)$currentUser->direction_id) {
                return back()->withErrors(['direction_id' => 'Ita so bele rejistu dadus ba Diresaun ne\'ebé atribui ba ita nia konta!'])->withInput();
            }
            if ($currentUser->division_id && (int)$request->division_id !== (int)$currentUser->division_id) {
                return back()->withErrors(['division_id' => 'Ita so bele rejistu dadus ba Divizaun ne\'ebé atribui ba ita nia konta!'])->withInput();
            }
        }

        // Validate cascading integrity on backend
        if ($request->filled('division_id')) {
            $validDiv = Division::where('id', $request->division_id)
                ->where('direction_id', $request->direction_id)
                ->exists();
            if (!$validDiv) {
                return back()->withErrors(['division_id' => 'Divizaun ne\'ebé hili la pertense ba Diresaun ne\'e.'])->withInput();
            }
        }

        if ($request->filled('sub_program_id') && $request->filled('program_id')) {
            $validSub = SubProgram::where('id', $request->sub_program_id)
                ->where('program_id', $request->program_id)
                ->exists();
            if (!$validSub) {
                return back()->withErrors(['sub_program_id' => 'Sub Programa ne\'ebé hili la pertense ba Programa ne\'e.'])->withInput();
            }
        }

        if ($request->filled('activity_id') && $request->filled('sub_program_id')) {
            $validAct = Activity::where('id', $request->activity_id)
                ->where('sub_program_id', $request->sub_program_id)
                ->exists();
            if (!$validAct) {
                return back()->withErrors(['activity_id' => 'Atividade ne\'ebé hili la pertense ba Sub Programa ne\'e.'])->withInput();
            }
        }

        if ($request->filled('budget_rubric_id') && $request->filled('budget_category_id')) {
            $validRub = BudgetRubric::where('id', $request->budget_rubric_id)
                ->where('budget_category_id', $request->budget_category_id)
                ->exists();
            if (!$validRub) {
                return back()->withErrors(['budget_rubric_id' => 'Rúbrika ne\'ebé hili la pertense ba Kategoria ne\'e.'])->withInput();
            }
        }

        if ($request->filled('budget_sub_rubric_id') && $request->filled('budget_rubric_id')) {
            $validSubRub = BudgetSubRubric::where('id', $request->budget_sub_rubric_id)
                ->where('budget_rubric_id', $request->budget_rubric_id)
                ->exists();
            if (!$validSubRub) {
                return back()->withErrors(['budget_sub_rubric_id' => 'Sub Rúbrika ne\'ebé hili la pertense ba Rúbrika ne\'e.'])->withInput();
            }
        }

        DB::beginTransaction();
        try {
            $maxNo = Budget::max('excel_no') ?? 0;
            $budget = new Budget($validated);
            $budget->excel_no = $maxNo + 1;
            $budget->virement = (float)($request->virement ?? 0);
            $budget->rectification = (float)($request->rectification ?? 0);
            $budget->obligation = (float)($request->obligation ?? 0);
            $budget->commitment = (float)($request->commitment ?? 0);
            $budget->paid_expenditure = (float)($request->paid_expenditure ?? 0);
            $budget->registration_date = $request->registration_date ?? now()->toDateString();
            $budget->created_by = Auth::id();

            // Auto-calculate all totals on backend
            $budget->recalculate();
            $budget->save();

            // Record transaction log
            TransactionLog::create([
                'budget_id' => $budget->id,
                'transaction_type' => 'ALLOCATION',
                'reference_type' => Budget::class,
                'reference_id' => $budget->id,
                'amount_before' => 0.00,
                'amount_change' => $budget->final_allocation,
                'amount_after' => $budget->final_allocation,
                'notes' => 'Rejistu liña orsamentu foun (NO ' . $budget->excel_no . ')',
                'user_id' => Auth::id(),
            ]);

            // Sync Komprimisu, Obligasaun & Gasta/Pagamentu sub-records
            $budget->syncFinancialSubRecords(Auth::id(), 'Rejistu foun husi Input Data (NO ' . $budget->excel_no . ')');

            // Record Audit Log
            AuditLog::create([
                'table_name' => 'budgets',
                'record_id' => $budget->id,
                'action' => 'CREATE',
                'column_name' => 'all',
                'old_value' => null,
                'new_value' => json_encode($budget->toArray()),
                'reason' => 'Kria linha orsamentu foun husi formuláriu',
                'ip_address' => $request->ip(),
                'user_id' => Auth::id(),
            ]);

            DB::commit();
            return redirect()->route('budgets.index', ['fiscal_year_id' => $budget->fiscal_year_id])
                ->with('success', "Liña orsamentu NO {$budget->excel_no} susesu kria!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erru bainhira kria orsamentu: ' . $e->getMessage())->withInput();
        }
    }

    public function update(Request $request, $id)
    {
        $budget = Budget::findOrFail($id);

        if ($budget->status === 'LOCKED' && !Auth::user()->isSuperAdmin()) {
            return back()->with('error', 'Orsamentu ida ne\'e xave ona (LOCKED). Presiza autorizasaun Superadmin atu muda.');
        }

        $validated = $request->validate([
            'direction_id' => 'required|exists:directions,id',
            'division_id' => 'required|exists:divisions,id',
            'program_id' => 'nullable|exists:programs,id',
            'sub_program_id' => 'nullable|exists:sub_programs,id',
            'activity_id' => 'nullable|exists:activities,id',
            'funding_source_id' => 'nullable|exists:funding_sources,id',
            'budget_category_id' => 'nullable|exists:budget_categories,id',
            'budget_rubric_id' => 'nullable|exists:budget_rubrics,id',
            'budget_sub_rubric_id' => 'nullable|exists:budget_sub_rubrics,id',
            'implementation_location_id' => 'nullable|exists:implementation_locations,id',
            'original_allocation' => 'required|numeric|min:0',
            'virement' => 'nullable|numeric',
            'rectification' => 'nullable|numeric',
            'obligation' => 'nullable|numeric|min:0',
            'commitment' => 'nullable|numeric|min:0',
            'paid_expenditure' => 'nullable|numeric',
            'quarterly_achievement' => 'nullable|string|max:100',
            'execution_notes' => 'nullable|string',
            'action_plan' => 'nullable|string',
            'status' => 'required|string|in:APROVADO,PENDING,DRAFT,LOCKED',
            'update_reason' => 'required|string|min:5',
        ], [
            'update_reason.required' => 'Favor hatama razaun mudansa orsamentu ba audit trail.',
        ]);

        // Security check: restrict regular users to their assigned department / division
        $currentUser = Auth::user();
        if ($currentUser && $currentUser->isUser()) {
            if ($currentUser->direction_id && (int)$request->direction_id !== (int)$currentUser->direction_id) {
                return back()->withErrors(['direction_id' => 'Ita so bele hadia dadus ba Diresaun ne\'ebé atribui ba ita nia konta!'])->withInput();
            }
            if ($currentUser->division_id && (int)$request->division_id !== (int)$currentUser->division_id) {
                return back()->withErrors(['division_id' => 'Ita so bele hadia dadus ba Divizaun ne\'ebé atribui ba ita nia konta!'])->withInput();
            }
        }

        $oldData = $budget->toArray();

        DB::beginTransaction();
        try {
            $budget->fill($validated);
            $budget->virement = (float)($request->virement ?? 0);
            $budget->rectification = (float)($request->rectification ?? 0);
            $budget->obligation = (float)($request->obligation ?? 0);
            $budget->commitment = (float)($request->commitment ?? 0);
            $budget->paid_expenditure = (float)($request->paid_expenditure ?? 0);
            $budget->updated_by = Auth::id();

            // Re-run backend financial formulas
            $budget->recalculate();
            $budget->save();

            // Audit log recording exact changes
            $newData = $budget->toArray();
            foreach ($validated as $field => $val) {
                if (isset($oldData[$field]) && (string)$oldData[$field] !== (string)$budget->$field) {
                    AuditLog::create([
                        'table_name' => 'budgets',
                        'record_id' => $budget->id,
                        'action' => 'UPDATE',
                        'column_name' => $field,
                        'old_value' => (string)$oldData[$field],
                        'new_value' => (string)$budget->$field,
                        'reason' => $request->input('update_reason', 'Mudansa dadus liña orsamentu'),
                        'ip_address' => $request->ip(),
                        'user_id' => Auth::id(),
                    ]);
                }
            }

            // Log Transaction if financial values changed
            if ((float)$oldData['final_allocation'] !== (float)$budget->final_allocation) {
                TransactionLog::create([
                    'budget_id' => $budget->id,
                    'transaction_type' => 'UPDATE_ALLOCATION',
                    'reference_type' => Budget::class,
                    'reference_id' => $budget->id,
                    'amount_before' => $oldData['final_allocation'],
                    'amount_change' => $budget->final_allocation - $oldData['final_allocation'],
                    'amount_after' => $budget->final_allocation,
                    'notes' => 'Mudansa dotasaun: ' . $request->input('update_reason'),
                    'user_id' => Auth::id(),
                ]);
            }

            // Sync Komprimisu, Obligasaun & Gasta/Pagamentu sub-records
            $budget->syncFinancialSubRecords(Auth::id(), $request->input('update_reason'));

            DB::commit();
            if ($request->input('redirect_to') === 'index') {
                return redirect()->route('budgets.index')
                    ->with('success', "Dadus orsamentu NO {$budget->excel_no} susesu atualiza!");
            }
            return redirect()->route('budgets.show', $budget->id)
                ->with('success', "Dadus orsamentu NO {$budget->excel_no} susesu atualiza!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erru durante atualizasaun: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Request $request, $id)
    {
        $budget = Budget::findOrFail($id);

        if ($budget->status === 'LOCKED' && !Auth::user()->isSuperAdmin()) {
            return back()->with('error', 'Orsamentu ida ne\'e xave ona (LOCKED). Presiza autorizasaun Superadmin atu hamoos.');
        }

        if ($budget->commitments()->exists() || $budget->obligations()->exists() || $budget->expenditures()->exists()) {
            return back()->with('error', 'La bele hamos liña orsamentu NO ' . $budget->excel_no . ' tanba iha ona transasaun finanseira (Komprimisu, Obligasaun, ka Gasta)!');
        }

        $reason = $request->input('delete_reason', 'Hamoos liña orsamentu NO ' . $budget->excel_no);

        DB::beginTransaction();
        try {
            AuditLog::create([
                'table_name' => 'budgets',
                'record_id' => $budget->id,
                'action' => 'DELETE',
                'column_name' => 'ALL',
                'old_value' => 'NO: ' . $budget->excel_no . ' | Dotasaun: $' . number_format($budget->final_allocation, 2),
                'new_value' => null,
                'reason' => $reason,
                'ip_address' => $request->ip(),
                'user_id' => Auth::id(),
            ]);

            $excelNo = $budget->excel_no;
            $budget->delete();
            DB::commit();

            return redirect()->route('budgets.index')->with('success', "Liña orsamentu NO {$excelNo} susesu hamos!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erru bainhira hamoos orsamentu: ' . $e->getMessage());
        }
    }

    public function getBudgetJson($id)
    {
        $budget = Budget::with([
            'direction', 'division', 'program', 'subProgram', 
            'activity', 'fundingSource', 'budgetCategory', 
            'budgetRubric', 'budgetSubRubric', 'implementationLocation',
            'creator', 'updater'
        ])->findOrFail($id);

        $budget->created_date_formatted = $budget->created_at ? $budget->created_at->setTimezone('Asia/Dili')->format('d/m/Y') : ($budget->registration_date ? date('d/m/Y', strtotime($budget->registration_date)) : '-');
        $budget->created_time_formatted = $budget->created_at ? $budget->created_at->setTimezone('Asia/Dili')->format('H:i:s') . ' OTL' : '-';
        $budget->creator_name = $budget->creator ? $budget->creator->name : 'Superadministradór DNPCC';

        $hasBeenUpdated = $budget->updated_at && $budget->updated_by;
        $budget->updated_date_formatted = $hasBeenUpdated ? $budget->updated_at->setTimezone('Asia/Dili')->format('d/m/Y') : '-';
        $budget->updated_time_formatted = $hasBeenUpdated ? $budget->updated_at->setTimezone('Asia/Dili')->format('H:i:s') . ' OTL' : '-';
        $budget->updater_name = ($hasBeenUpdated && $budget->updater) ? $budget->updater->name : '-';

        return response()->json($budget);
    }

    public function reversal(Request $request, $id)
    {
        $request->validate([
            'reversal_reason' => 'required|string|min:10',
        ], [
            'reversal_reason.required' => 'Favor hatama razaun legal ba anulasaun/reversaun orsamentu.',
        ]);

        $budget = Budget::findOrFail($id);

        if (!Auth::user()->isAdmin()) {
            abort(403, 'Apenas Administrador ka Superadmin bele halo reversaun orsamentu.');
        }

        DB::beginTransaction();
        try {
            $budget->status = 'REVERSED';
            $budget->updated_by = Auth::id();
            $budget->save();

            AuditLog::create([
                'table_name' => 'budgets',
                'record_id' => $budget->id,
                'action' => 'REVERSE',
                'column_name' => 'status',
                'old_value' => 'APROVADO',
                'new_value' => 'REVERSED',
                'reason' => $request->reversal_reason,
                'ip_address' => $request->ip(),
                'user_id' => Auth::id(),
            ]);

            TransactionLog::create([
                'budget_id' => $budget->id,
                'transaction_type' => 'REVERSAL',
                'reference_type' => Budget::class,
                'reference_id' => $budget->id,
                'amount_before' => $budget->final_allocation,
                'amount_change' => 0.00,
                'amount_after' => $budget->final_allocation,
                'notes' => 'Reversaun orsamentu: ' . $request->reversal_reason,
                'user_id' => Auth::id(),
            ]);

            DB::commit();
            return back()->with('success', 'Liña orsamentu anula/reverte ona ho susesu.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erru durante reversaun: ' . $e->getMessage());
        }
    }

    // Cascading Dropdown APIs
    public function getDivisions($directionId)
    {
        $user = Auth::user();
        $query = Division::where('direction_id', $directionId)
            ->where('is_active', true);

        // Se utilizador iha papél 'user' no iha divizaun atribuidu, so fo sai ninia divizaun de'it
        if ($user && $user->isUser() && $user->division_id) {
            $query->where('id', $user->division_id);
        }

        $divisions = $query->orderBy('code')
            ->get(['id', 'code', 'name', 'full_name']);
        return response()->json($divisions);
    }

    public function getPrograms($divisionId = null)
    {
        $query = Program::where('is_active', true)->orderBy('code');
        if ($divisionId && $divisionId !== 'all') {
            $query->where(function($q) use ($divisionId) {
                $q->where('division_id', $divisionId)->orWhereNull('division_id');
            });
        }
        $programs = $query->get(['id', 'code', 'name', 'full_name', 'division_id']);
        return response()->json($programs);
    }

    public function getSubPrograms($programId)
    {
        $subPrograms = SubProgram::where('program_id', $programId)
            ->where('is_active', true)
            ->orderBy('code')
            ->get(['id', 'code', 'name', 'full_name']);
        return response()->json($subPrograms);
    }

    public function getActivities($subProgramId)
    {
        $activities = Activity::where('sub_program_id', $subProgramId)
            ->where('is_active', true)
            ->orderBy('code')
            ->get(['id', 'code', 'name', 'full_name']);
        return response()->json($activities);
    }

    public function getRubrics($categoryId)
    {
        $rubrics = BudgetRubric::where('budget_category_id', $categoryId)
            ->where('is_active', true)
            ->orderBy('code')
            ->get(['id', 'code', 'name', 'full_name']);
        return response()->json($rubrics);
    }

    public function getSubRubrics($rubricId)
    {
        $subRubrics = BudgetSubRubric::where('budget_rubric_id', $rubricId)
            ->where('is_active', true)
            ->orderBy('code')
            ->get(['id', 'code', 'name', 'full_name']);
        return response()->json($subRubrics);
    }

    // Excel Export
    public function exportExcel(Request $request)
    {
        $query = Budget::with([
            'direction', 'division', 'program', 'subProgram', 
            'activity', 'fundingSource', 'budgetCategory', 
            'budgetRubric', 'budgetSubRubric', 'implementationLocation'
        ]);

        if ($request->filled('fiscal_year_id')) {
            $query->where('fiscal_year_id', $request->fiscal_year_id);
        }
        if ($request->filled('direction_id')) {
            $query->where('direction_id', $request->direction_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $budgets = $query->orderBy('excel_no')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('INPUT_DATA');

        // Headers matching original Excel exactly
        $headers = [
            'NO', 'DIRESAUN', 'DIVIZAUN', 'PROGRAMA', 'SUB PROGRAMA', 'ATIVIDADE',
            'FONTES FINANSAMENTO', 'KATEGORIA ORCAMENTO', 'RUBRIKA', 'SUB RUBRIKA',
            'LOKAL IMPLEMENTASAUN', 'DOTASAUN ORIGINAL', 'VIREMENT (ALTERASAUN)',
            'RATIVIKATIVU', 'DOTASAUN FINAL', 'OBLIGASAUN', 'KOMPRIMISU', 'GASTA',
            'GASTU  ACTUAL', 'OSAN RESTU', 'ATIJIMENTU EZEKUSAUN TRIMESTER',
            'PROSESU EZEKUSAUN', 'KLASIFIKASAUN DESENPENHO', 'NOTA OBSERVASAUN EZEKUSAUN',
            'PLANO ASAUN BA OIN', 'STATUS', 'DATA REGISTU', 'DATA UP DATE'
        ];

        $sheet->fromArray([$headers], null, 'A1');

        $rows = [];
        foreach ($budgets as $b) {
            $rows[] = [
                $b->excel_no,
                $b->direction ? $b->direction->full_name : '',
                $b->division ? $b->division->full_name : '',
                $b->program ? $b->program->full_name : '',
                $b->subProgram ? $b->subProgram->full_name : '',
                $b->activity ? $b->activity->full_name : '',
                $b->fundingSource ? $b->fundingSource->full_name : '',
                $b->budgetCategory ? $b->budgetCategory->full_name : '',
                $b->budgetRubric ? $b->budgetRubric->full_name : '',
                $b->budgetSubRubric ? $b->budgetSubRubric->full_name : '',
                $b->implementationLocation ? $b->implementationLocation->full_name : '',
                $b->original_allocation,
                $b->virement,
                $b->rectification,
                $b->final_allocation,
                $b->obligation,
                $b->commitment,
                $b->paid_expenditure,
                $b->actual_expenditure,
                $b->remaining_budget,
                $b->quarterly_achievement,
                $b->execution_rate,
                $b->performance_status,
                $b->execution_notes,
                $b->action_plan,
                $b->status,
                $b->registration_date ? $b->registration_date->format('Y-m-d') : '',
                $b->updated_at ? $b->updated_at->format('Y-m-d H:i') : '',
            ];
        }

        $sheet->fromArray($rows, null, 'A2');

        // Style headers
        $headerRange = 'A1:AB1';
        $sheet->getStyle($headerRange)->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle($headerRange)->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setRGB('1E3A8A');

        // Auto width
        foreach (range('A', 'Z') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->getColumnDimension('AA')->setAutoSize(true);
        $sheet->getColumnDimension('AB')->setAutoSize(true);

        $fileName = 'Relatoriu_INPUT_DATA_' . date('Ymd_His') . '.xlsx';
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function() use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    // PDF Export
    public function exportPdf(Request $request)
    {
        $query = Budget::with([
            'direction', 'division', 'program', 'activity', 'budgetCategory'
        ]);

        if ($request->filled('fiscal_year_id')) {
            $query->where('fiscal_year_id', $request->fiscal_year_id);
        }
        if ($request->filled('direction_id')) {
            $query->where('direction_id', $request->direction_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $budgets = $query->orderBy('excel_no')->get();

        $totals = [
            'original' => $budgets->sum('original_allocation'),
            'final' => $budgets->sum('final_allocation'),
            'commitment' => $budgets->sum('commitment'),
            'obligation' => $budgets->sum('obligation'),
            'paid' => $budgets->sum('paid_expenditure'),
            'actual' => $budgets->sum('actual_expenditure'),
            'remaining' => $budgets->sum('remaining_budget'),
        ];

        $pdf = Pdf::loadView('reports.templates.budget_pdf', compact('budgets', 'totals'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Relatoriu_Geral_Orsamentu_' . date('Ymd_His') . '.pdf');
    }
}
