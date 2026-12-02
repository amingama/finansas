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
use App\Models\Notice;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->buildDashboardData($request, false);
        return view('dashboard.index', $data);
    }

    public function publicDashboard(Request $request)
    {
        $data = $this->buildDashboardData($request, true);
        return view('dashboard.public', $data);
    }

    private function buildDashboardData(Request $request, bool $isPublic = false)
    {
        $currentYear = FiscalYear::where('is_current', true)->first() ?? FiscalYear::first();
        $selectedYearId = $request->input('fiscal_year_id', $currentYear ? $currentYear->id : null);

        // Base Query with Filter Support
        $query = Budget::query();

        if ($selectedYearId) {
            $query->where('budgets.fiscal_year_id', $selectedYearId);
        }

        // Apply filters with explicit table qualification to avoid ambiguous column collisions on joins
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
        if ($request->filled('funding_source_id')) {
            $query->where('budgets.funding_source_id', $request->funding_source_id);
        }
        if ($request->filled('budget_category_id')) {
            $query->where('budgets.budget_category_id', $request->budget_category_id);
        }
        if ($request->filled('budget_rubric_id')) {
            $query->where('budgets.budget_rubric_id', $request->budget_rubric_id);
        }
        if ($request->filled('budget_sub_rubric_id')) {
            $query->where('budgets.budget_sub_rubric_id', $request->budget_sub_rubric_id);
        }
        if ($request->filled('implementation_location_id')) {
            $query->where('budgets.implementation_location_id', $request->implementation_location_id);
        }
        if ($request->filled('status')) {
            $query->where('budgets.status', $request->status);
        }
        if ($request->filled('quarter')) {
            $query->where('budgets.quarterly_achievement', $request->quarter);
        }

        // Restrict regular users to their assigned department/division if applicable (internal only)
        if (!$isPublic) {
            $user = auth()->user();
            if ($user && $user->isUser()) {
                if ($user->division_id) {
                    $query->where('budgets.division_id', $user->division_id);
                } elseif ($user->direction_id) {
                    $query->where('budgets.direction_id', $user->direction_id);
                }
            }
        }

        // 1. KPI Metrics
        $kpi = (clone $query)->toBase()->selectRaw('
            COALESCE(SUM(budgets.original_allocation), 0) as total_original,
            COALESCE(SUM(budgets.virement), 0) as total_virement,
            COALESCE(SUM(budgets.rectification), 0) as total_rectification,
            COALESCE(SUM(budgets.final_allocation), 0) as total_final,
            COALESCE(SUM(budgets.commitment), 0) as total_commitment,
            COALESCE(SUM(budgets.obligation), 0) as total_obligation,
            COALESCE(SUM(budgets.paid_expenditure), 0) as total_paid,
            COALESCE(SUM(budgets.actual_expenditure), 0) as total_actual,
            COALESCE(SUM(budgets.remaining_budget), 0) as total_remaining,
            COUNT(*) as total_records
        ')->first();

        $overallRate = $kpi->total_final > 0 ? (($kpi->total_actual / $kpi->total_final) * 100) : 0;
        $kpi->overall_rate = round($overallRate, 2);
        $kpi->restu_dotasaun = $kpi->total_final - $kpi->total_paid;

        // 2. Chart & Matrix: Execution by Direction
        $byDirection = (clone $query)
            ->join('directions', 'budgets.direction_id', '=', 'directions.id')
            ->select(
                'directions.id',
                'directions.name as direction_name',
                'directions.code as direction_code',
                'directions.full_name as direction_full',
                DB::raw('COALESCE(SUM(budgets.original_allocation), 0) as original_allocation'),
                DB::raw('COALESCE(SUM(budgets.virement), 0) as virement'),
                DB::raw('COALESCE(SUM(budgets.rectification), 0) as rectification'),
                DB::raw('COALESCE(SUM(budgets.final_allocation), 0) as final_allocation'),
                DB::raw('COALESCE(SUM(budgets.obligation), 0) as obligation'),
                DB::raw('COALESCE(SUM(budgets.commitment), 0) as commitment'),
                DB::raw('COALESCE(SUM(budgets.paid_expenditure), 0) as paid_expenditure'),
                DB::raw('COALESCE(SUM(budgets.actual_expenditure), 0) as actual_expenditure'),
                DB::raw('COALESCE(SUM(budgets.remaining_budget), 0) as remaining_budget')
            )
            ->groupBy('directions.id', 'directions.name', 'directions.code', 'directions.full_name')
            ->orderBy('final_allocation', 'desc')
            ->get()
            ->map(function ($d) {
                $rate = $d->final_allocation > 0 ? (($d->actual_expenditure / $d->final_allocation) * 100) : 0;
                $d->execution_rate = round($rate, 2);
                if ($rate >= 75) {
                    $d->perf_color = '#16a34a'; // Green
                    $d->perf_label = 'Ezekusaun Diak';
                    $d->perf_badge = 'bg-success';
                } elseif ($rate >= 50) {
                    $d->perf_color = '#eab308'; // Yellow
                    $d->perf_label = 'Ezekusaun Moderadu';
                    $d->perf_badge = 'bg-warning text-dark';
                } elseif ($rate >= 20) {
                    $d->perf_color = '#f97316'; // Orange
                    $d->perf_label = 'Ezekusaun Ki\'ik';
                    $d->perf_badge = 'bg-orange text-white';
                } else {
                    $d->perf_color = '#dc2626'; // Red
                    $d->perf_label = 'Preokupante';
                    $d->perf_badge = 'bg-danger';
                }
                return $d;
            });

        // 3. Chart: Execution by Program
        $byProgram = (clone $query)
            ->leftJoin('programs', 'budgets.program_id', '=', 'programs.id')
            ->select(
                DB::raw("COALESCE(programs.name, 'Sem Programa') as program_name"),
                DB::raw("COALESCE(programs.code, '-') as program_code"),
                DB::raw('COALESCE(SUM(budgets.final_allocation), 0) as final_allocation'),
                DB::raw('COALESCE(SUM(budgets.actual_expenditure), 0) as actual_expenditure'),
                DB::raw('COALESCE(SUM(budgets.remaining_budget), 0) as remaining_budget')
            )
            ->groupBy('programs.id', 'programs.name', 'programs.code')
            ->orderBy('final_allocation', 'desc')
            ->get();

        // 4. Chart: Execution by Category (Pie Chart 1 Looker Studio)
        $byCategory = (clone $query)
            ->leftJoin('budget_categories', 'budgets.budget_category_id', '=', 'budget_categories.id')
            ->select(
                DB::raw("COALESCE(budget_categories.code, 'N/A') as category_code"),
                DB::raw("COALESCE(budget_categories.name, 'Outros') as category_name"),
                DB::raw('COALESCE(SUM(budgets.original_allocation), 0) as original_allocation'),
                DB::raw('COALESCE(SUM(budgets.final_allocation), 0) as final_allocation'),
                DB::raw('COALESCE(SUM(budgets.obligation), 0) as obligation'),
                DB::raw('COALESCE(SUM(budgets.commitment), 0) as commitment'),
                DB::raw('COALESCE(SUM(budgets.paid_expenditure), 0) as paid_expenditure'),
                DB::raw('COALESCE(SUM(budgets.actual_expenditure), 0) as actual_expenditure'),
                DB::raw('COALESCE(SUM(budgets.remaining_budget), 0) as remaining_budget')
            )
            ->groupBy('budget_categories.id', 'budget_categories.code', 'budget_categories.name')
            ->orderBy('final_allocation', 'desc')
            ->get()
            ->map(function ($c) {
                $c->final_allocation = (float) $c->final_allocation;
                $c->original_allocation = (float) $c->original_allocation;
                $c->actual_expenditure = (float) $c->actual_expenditure;
                $rate = $c->final_allocation > 0 ? (($c->actual_expenditure / $c->final_allocation) * 100) : 0;
                $c->execution_rate = round($rate, 2);
                return $c;
            });

        // 5. Chart: Execution by Funding Source (Pie Chart 2 Looker Studio)
        $byFundingSource = (clone $query)
            ->leftJoin('funding_sources', 'budgets.funding_source_id', '=', 'funding_sources.id')
            ->select(
                DB::raw("COALESCE(funding_sources.name, 'Tesouro / Outros') as source_name"),
                DB::raw("COALESCE(funding_sources.code, 'N/A') as source_code"),
                DB::raw('COALESCE(SUM(budgets.final_allocation), 0) as final_allocation'),
                DB::raw('COALESCE(SUM(budgets.actual_expenditure), 0) as actual_expenditure'),
                DB::raw('COALESCE(SUM(budgets.remaining_budget), 0) as remaining_budget')
            )
            ->groupBy('funding_sources.id', 'funding_sources.name', 'funding_sources.code')
            ->orderBy('final_allocation', 'desc')
            ->get()
            ->map(function ($f) {
                $f->final_allocation = (float) $f->final_allocation;
                $f->actual_expenditure = (float) $f->actual_expenditure;
                return $f;
            });

        // 6. Chart: Execution by Division (Chart 3 Looker Studio)
        $byDivision = (clone $query)
            ->leftJoin('divisions', 'budgets.division_id', '=', 'divisions.id')
            ->select(
                DB::raw("COALESCE(divisions.name, 'Geral') as division_name"),
                DB::raw("COALESCE(divisions.code, '-') as division_code"),
                DB::raw('COALESCE(SUM(budgets.final_allocation), 0) as final_allocation'),
                DB::raw('COALESCE(SUM(budgets.actual_expenditure), 0) as actual_expenditure'),
                DB::raw('COALESCE(SUM(budgets.remaining_budget), 0) as remaining_budget')
            )
            ->groupBy('divisions.id', 'divisions.name', 'divisions.code')
            ->orderBy('final_allocation', 'desc')
            ->take(12)
            ->get()
            ->map(function ($div) {
                $rate = $div->final_allocation > 0 ? (($div->actual_expenditure / $div->final_allocation) * 100) : 0;
                $div->execution_rate = round($rate, 2);
                return $div;
            });

        // 7. Table: Observasaun & Plano Asaun (Tab Observasaun Looker Studio)
        $observations = (clone $query)
            ->where(function ($q) {
                $q->whereNotNull('budgets.execution_notes')->where('budgets.execution_notes', '!=', '')
                  ->orWhereNotNull('budgets.action_plan')->where('budgets.action_plan', '!=', '');
            })
            ->with(['direction', 'division', 'budgetCategory'])
            ->orderBy('budgets.excel_no')
            ->take(30)
            ->get();

        // 8. Table: Obliga + Kompri Detailed Progression (Tab Obliga+Kompri Looker Studio)
        $obligationsCommitments = (clone $query)
            ->where(function ($q) {
                $q->where('budgets.obligation', '>', 0)
                  ->orWhere('budgets.commitment', '>', 0)
                  ->orWhere('budgets.paid_expenditure', '>', 0);
            })
            ->with(['direction', 'division', 'budgetRubric'])
            ->orderBy('budgets.actual_expenditure', 'desc')
            ->take(30)
            ->get();

        // Master lists for filter dropdowns
        $fiscalYears = FiscalYear::orderBy('year', 'desc')->get();
        $directions = Direction::where('is_active', true)->orderBy('code')->get();
        $divisions = $request->filled('direction_id') 
            ? Division::where('direction_id', $request->direction_id)->where('is_active', true)->orderBy('code')->get() 
            : Division::where('is_active', true)->orderBy('code')->get();
        $programs = Program::where('is_active', true)->orderBy('code')->get();
        $subPrograms = $request->filled('program_id')
            ? SubProgram::where('program_id', $request->program_id)->where('is_active', true)->orderBy('code')->get()
            : SubProgram::where('is_active', true)->orderBy('code')->get();
        $activities = $request->filled('sub_program_id')
            ? Activity::where('sub_program_id', $request->sub_program_id)->where('is_active', true)->orderBy('code')->get()
            : Activity::where('is_active', true)->orderBy('code')->get();
        $fundingSources = FundingSource::where('is_active', true)->orderBy('code')->get();
        $categories = BudgetCategory::where('is_active', true)->orderBy('code')->get();
        $rubrics = $request->filled('budget_category_id')
            ? BudgetRubric::where('budget_category_id', $request->budget_category_id)->where('is_active', true)->orderBy('code')->get()
            : BudgetRubric::where('is_active', true)->orderBy('code')->get();
        $subRubrics = $request->filled('budget_rubric_id')
            ? BudgetSubRubric::where('budget_rubric_id', $request->budget_rubric_id)->where('is_active', true)->orderBy('code')->get()
            : BudgetSubRubric::where('is_active', true)->orderBy('code')->get();
        $locations = ImplementationLocation::where('is_active', true)->orderBy('code')->get();

        // 9. Datasets for 10 Budget Classifications (Charts & Detailed Tables)
        $classDiresaun = $this->getClassificationSummary($query, 'directions', 'direction_id');
        $classDivizaun = $this->getClassificationSummary($query, 'divisions', 'division_id');
        $classPrograma = $this->getClassificationSummary($query, 'programs', 'program_id');
        $classSubPrograma = $this->getClassificationSummary($query, 'sub_programs', 'sub_program_id');
        $classAtividade = $this->getClassificationSummary($query, 'activities', 'activity_id');
        $classFontes = $this->getClassificationSummary($query, 'funding_sources', 'funding_source_id');
        $classKategoria = $this->getClassificationSummary($query, 'budget_categories', 'budget_category_id');
        $classRubrika = $this->getClassificationSummary($query, 'budget_rubrics', 'budget_rubric_id');
        $classSubRubrika = $this->getClassificationSummary($query, 'budget_sub_rubrics', 'budget_sub_rubric_id');
        $classLokal = $this->getClassificationSummary($query, 'implementation_locations', 'implementation_location_id');

        // Fetch Top Active Notices for Digital Notice Board Section
        $dashboardNotices = Notice::active()
            ->with(['category', 'attachments'])
            ->orderBy('is_pinned', 'desc')
            ->orderByRaw("FIELD(importance, 'critical', 'urgent', 'important', 'normal')")
            ->orderBy('published_at', 'desc')
            ->take(6)
            ->get();

        return compact(
            'kpi',
            'overallRate',
            'byDirection',
            'byProgram',
            'byCategory',
            'byFundingSource',
            'byDivision',
            'observations',
            'obligationsCommitments',
            'fiscalYears',
            'selectedYearId',
            'directions',
            'divisions',
            'programs',
            'subPrograms',
            'activities',
            'fundingSources',
            'categories',
            'rubrics',
            'subRubrics',
            'locations',
            'dashboardNotices',
            'classDiresaun',
            'classDivizaun',
            'classPrograma',
            'classSubPrograma',
            'classAtividade',
            'classFontes',
            'classKategoria',
            'classRubrika',
            'classSubRubrika',
            'classLokal'
        );
    }

    private function getClassificationSummary($baseQuery, $table, $foreignKey)
    {
        return (clone $baseQuery)
            ->join($table, "budgets.{$foreignKey}", '=', "{$table}.id")
            ->select(
                "{$table}.id as entity_id",
                "{$table}.code as entity_code",
                "{$table}.name as entity_name",
                "{$table}.full_name as entity_full_name",
                DB::raw('COALESCE(SUM(budgets.original_allocation), 0) as original_allocation'),
                DB::raw('COALESCE(SUM(budgets.virement), 0) as virement'),
                DB::raw('COALESCE(SUM(budgets.rectification), 0) as rectification'),
                DB::raw('COALESCE(SUM(budgets.final_allocation), 0) as final_allocation'),
                DB::raw('COALESCE(SUM(budgets.paid_expenditure), 0) as paid_expenditure'),
                DB::raw('COALESCE(SUM(budgets.commitment), 0) as commitment'),
                DB::raw('COALESCE(SUM(budgets.obligation), 0) as obligation'),
                DB::raw('COALESCE(SUM(budgets.actual_expenditure), 0) as actual_expenditure'),
                DB::raw('COALESCE(SUM(budgets.remaining_budget), 0) as remaining_budget')
            )
            ->groupBy("{$table}.id", "{$table}.code", "{$table}.name", "{$table}.full_name")
            ->orderBy('final_allocation', 'desc')
            ->get()
            ->map(function ($item) {
                $final = (float)$item->final_allocation;
                $actual = (float)$item->actual_expenditure;
                $gasta = (float)$item->paid_expenditure;
                $oblig = (float)$item->obligation;
                
                $rate = $final > 0 ? (($actual / $final) * 100) : 0;
                $item->execution_rate = round($rate, 2);
                $item->remaining_budget_real = $final - $gasta - $oblig;
                
                if ($rate >= 75) {
                    $item->perf_color = '#16a34a'; // Verde
                    $item->perf_badge = 'bg-success';
                    $item->perf_label = 'Verde (75-100%)';
                } elseif ($rate >= 60) {
                    $item->perf_color = '#84cc16'; // Olive
                    $item->perf_badge = 'text-white';
                    $item->perf_badge_style = 'background-color: #84cc16; color: #fff;';
                    $item->perf_label = 'Olive (60-75%)';
                } elseif ($rate >= 40) {
                    $item->perf_color = '#eab308'; // Kinur
                    $item->perf_badge = 'bg-warning text-dark';
                    $item->perf_label = 'Kinur (40-60%)';
                } elseif ($rate > 0) {
                    $item->perf_color = '#dc2626'; // Mean
                    $item->perf_badge = 'bg-danger text-white';
                    $item->perf_label = 'Mean (0-40%)';
                } else {
                    $item->perf_color = '#94a3b8'; // N/A
                    $item->perf_badge = 'bg-secondary text-white';
                    $item->perf_label = '0% / N/A';
                }
                
                return $item;
            });
    }
}
