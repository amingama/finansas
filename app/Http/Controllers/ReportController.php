<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Budget;
use App\Models\FiscalYear;
use App\Models\Direction;
use App\Models\Division;
use App\Models\Program;
use App\Models\BudgetCategory;
use App\Models\TransactionLog;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $reportType = $request->input('type', 'geral');
        $fiscalYears = FiscalYear::orderBy('year', 'desc')->get();
        $currentYear = FiscalYear::where('is_current', true)->first() ?? FiscalYear::first();
        $selectedYearId = $request->input('fiscal_year_id', $currentYear ? $currentYear->id : null);

        $directions = Direction::where('is_active', true)->orderBy('code')->get();
        $programs = Program::where('is_active', true)->orderBy('code')->get();
        $categories = BudgetCategory::where('is_active', true)->orderBy('code')->get();

        $query = Budget::with(['direction', 'division', 'program', 'subProgram', 'activity', 'budgetCategory', 'budgetRubric', 'budgetSubRubric']);

        if ($selectedYearId) {
            $query->where('fiscal_year_id', $selectedYearId);
        }
        if ($request->filled('direction_id')) {
            $query->where('direction_id', $request->direction_id);
        }
        if ($request->filled('program_id')) {
            $query->where('program_id', $request->program_id);
        }
        if ($request->filled('budget_category_id')) {
            $query->where('budget_category_id', $request->budget_category_id);
        }
        if ($request->filled('quarter')) {
            $query->where('quarterly_achievement', $request->quarter);
        }

        $reportTitle = 'Relatoriu Geral Orsamentu';
        $reportData = collect();
        $aggregatedData = null;

        switch ($reportType) {
            case 'dotasaun_original':
                $reportTitle = 'Relatóriu Dotasaun Orijinál';
                $reportData = $query->orderBy('original_allocation', 'desc')->paginate(30);
                break;
            case 'virement':
                $reportTitle = 'Relatóriu Virement (Alterasaun Orsamentu)';
                $reportData = $query->where('virement', '!=', 0)->orderBy('virement', 'desc')->paginate(30);
                break;
            case 'rativikativu':
                $reportTitle = 'Relatóriu Orsamentu Rativikativu';
                $reportData = $query->where('rectification', '!=', 0)->orderBy('rectification', 'desc')->paginate(30);
                break;
            case 'dotasaun_final':
                $reportTitle = 'Relatóriu Dotasaun Finál';
                $reportData = $query->orderBy('final_allocation', 'desc')->paginate(30);
                break;
            case 'komprimisu':
                $reportTitle = 'Relatóriu Komprimisu (Commitment / CPV)';
                $reportData = $query->where('commitment', '>', 0)->orderBy('commitment', 'desc')->paginate(30);
                break;
            case 'obligasaun':
                $reportTitle = 'Relatóriu Obligasaun';
                $reportData = $query->where('obligation', '>', 0)->orderBy('obligation', 'desc')->paginate(30);
                break;
            case 'gasta':
                $reportTitle = 'Relatóriu Gasta (Despeza Paga)';
                $reportData = $query->where('paid_expenditure', '!=', 0)->orderBy('paid_expenditure', 'desc')->paginate(30);
                break;
            case 'gastu_actual':
                $reportTitle = 'Relatóriu Gastu Atual';
                $reportData = $query->orderBy('actual_expenditure', 'desc')->paginate(30);
                break;
            case 'osan_restu':
                $reportTitle = 'Relatóriu Osan Restu (Saldo Disponível)';
                $reportData = $query->orderBy('remaining_budget', 'asc')->paginate(30);
                break;
            case 'diresaun':
                $reportTitle = 'Relatóriu Ezekusaun por Direção';
                $aggregatedData = (clone $query)->join('directions', 'budgets.direction_id', '=', 'directions.id')
                    ->select(
                        'directions.code',
                        'directions.name',
                        DB::raw('COUNT(budgets.id) as total_lines'),
                        DB::raw('SUM(original_allocation) as total_original'),
                        DB::raw('SUM(virement) as total_virement'),
                        DB::raw('SUM(rectification) as total_rectification'),
                        DB::raw('SUM(final_allocation) as total_final'),
                        DB::raw('SUM(commitment) as total_commitment'),
                        DB::raw('SUM(obligation) as total_obligation'),
                        DB::raw('SUM(paid_expenditure) as total_paid'),
                        DB::raw('SUM(actual_expenditure) as total_actual'),
                        DB::raw('SUM(remaining_budget) as total_remaining')
                    )
                    ->groupBy('directions.id', 'directions.code', 'directions.name')
                    ->get();
                break;
            case 'programa':
                $reportTitle = 'Relatóriu Ezekusaun por Programa';
                $aggregatedData = (clone $query)->leftJoin('programs', 'budgets.program_id', '=', 'programs.id')
                    ->select(
                        'programs.code',
                        DB::raw("COALESCE(programs.name, 'Sem Programa') as name"),
                        DB::raw('COUNT(budgets.id) as total_lines'),
                        DB::raw('SUM(final_allocation) as total_final'),
                        DB::raw('SUM(actual_expenditure) as total_actual'),
                        DB::raw('SUM(remaining_budget) as total_remaining')
                    )
                    ->groupBy('programs.id', 'programs.code', 'programs.name')
                    ->get();
                break;
            case 'kategoria':
                $reportTitle = 'Relatóriu Ezekusaun por Categoria Orsamentu';
                $aggregatedData = (clone $query)->leftJoin('budget_categories', 'budgets.budget_category_id', '=', 'budget_categories.id')
                    ->select(
                        'budget_categories.code',
                        DB::raw("COALESCE(budget_categories.name, 'Outros') as name"),
                        DB::raw('COUNT(budgets.id) as total_lines'),
                        DB::raw('SUM(final_allocation) as total_final'),
                        DB::raw('SUM(actual_expenditure) as total_actual'),
                        DB::raw('SUM(remaining_budget) as total_remaining')
                    )
                    ->groupBy('budget_categories.id', 'budget_categories.code', 'budget_categories.name')
                    ->get();
                break;
            case 'transasaun':
                $reportTitle = 'Relatóriu Históriku Transasaun';
                $reportData = TransactionLog::with(['budget.direction', 'user'])
                    ->orderBy('created_at', 'desc')
                    ->paginate(30);
                break;
            case 'audit':
                $reportTitle = 'Relatóriu Audit Trail Sistema';
                $reportData = AuditLog::with('user')->orderBy('created_at', 'desc')->paginate(30);
                break;
            case 'geral':
            default:
                $reportTitle = 'Relatóriu Jerál Orsamentu';
                $reportData = $query->orderBy('excel_no')->paginate(30);
                break;
        }

        $totals = (clone $query)->reorder()->without(['direction', 'division', 'program', 'subProgram', 'activity', 'budgetCategory', 'budgetRubric', 'budgetSubRubric'])
            ->toBase()->selectRaw('
                COALESCE(SUM(original_allocation), 0) as total_original,
                COALESCE(SUM(virement), 0) as total_virement,
                COALESCE(SUM(rectification), 0) as total_rectification,
                COALESCE(SUM(final_allocation), 0) as total_final,
                COALESCE(SUM(commitment), 0) as total_commitment,
                COALESCE(SUM(obligation), 0) as total_obligation,
                COALESCE(SUM(paid_expenditure), 0) as total_paid,
                COALESCE(SUM(actual_expenditure), 0) as total_actual,
                COALESCE(SUM(remaining_budget), 0) as total_remaining
            ')->first();

        return view('reports.index', compact(
            'reportType', 'reportTitle', 'reportData', 'aggregatedData',
            'totals', 'fiscalYears', 'selectedYearId', 'directions',
            'programs', 'categories'
        ));
    }
}
