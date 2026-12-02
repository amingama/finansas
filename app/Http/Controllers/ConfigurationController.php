<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Direction;
use App\Models\Division;
use App\Models\Program;
use App\Models\SubProgram;
use App\Models\Activity;
use App\Models\BudgetCategory;
use App\Models\BudgetRubric;
use App\Models\BudgetSubRubric;
use App\Models\FiscalYear;
use App\Models\BudgetStatus;
use App\Models\FundingSource;
use App\Models\ImplementationLocation;
use App\Models\Budget;

class ConfigurationController extends Controller
{
    // ==========================================
    // 1. DIRESAUN (Directions)
    // ==========================================
    public function directions(Request $request)
    {
        $search = $request->input('search');
        $query = Direction::withCount(['divisions', 'budgets']);
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%");
            });
        }
        $directions = $query->orderBy('code')->paginate(15)->withQueryString();
        return view('configurations.directions.index', compact('directions', 'search'));
    }

    public function storeDirection(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:directions,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        Direction::create($validated);
        return back()->with('success', 'Diresaun foun susesu kria!');
    }

    public function updateDirection(Request $request, $id)
    {
        $direction = Direction::findOrFail($id);
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('directions', 'code')->ignore($direction->id)],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        $direction->update($validated);
        return back()->with('success', 'Diresaun susesu atualiza!');
    }

    public function destroyDirection($id)
    {
        $direction = Direction::findOrFail($id);
        if ($direction->divisions()->exists()) {
            return back()->with('error', 'La bele hamos Diresaun ida ne\'e tanba sei iha Divizaun ' . $direction->divisions()->count() . ' ne\'ebé ligadu!');
        }
        if ($direction->budgets()->exists()) {
            return back()->with('error', 'La bele hamos Diresaun ida ne\'e tanba sei uza husi ' . $direction->budgets()->count() . ' liña orsamentu!');
        }
        $direction->delete();
        return back()->with('success', 'Diresaun susesu hamos!');
    }

    // ==========================================
    // 2. DIVIZAUN (Divisions)
    // ==========================================
    public function divisions(Request $request)
    {
        $search = $request->input('search');
        $directionId = $request->input('direction_id');
        $query = Division::with(['direction'])->withCount(['programs', 'budgets']);
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%");
            });
        }
        if ($directionId) {
            $query->where('direction_id', $directionId);
        }
        $divisions = $query->orderBy('code')->paginate(15)->withQueryString();
        $directions = Direction::where('is_active', true)->orderBy('code')->get();
        return view('configurations.divisions.index', compact('divisions', 'directions', 'search', 'directionId'));
    }

    public function storeDivision(Request $request)
    {
        $validated = $request->validate([
            'direction_id' => 'required|exists:directions,id',
            'code' => 'required|string|max:50|unique:divisions,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        Division::create($validated);
        return back()->with('success', 'Divizaun foun susesu kria!');
    }

    public function updateDivision(Request $request, $id)
    {
        $division = Division::findOrFail($id);
        $validated = $request->validate([
            'direction_id' => 'required|exists:directions,id',
            'code' => ['required', 'string', 'max:50', Rule::unique('divisions', 'code')->ignore($division->id)],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        $division->update($validated);
        return back()->with('success', 'Divizaun susesu atualiza!');
    }

    public function destroyDivision($id)
    {
        $division = Division::findOrFail($id);
        if ($division->programs()->exists()) {
            return back()->with('error', 'La bele hamos Divizaun ida ne\'e tanba sei iha Programa ne\'ebé ligadu!');
        }
        if ($division->budgets()->exists()) {
            return back()->with('error', 'La bele hamos Divizaun ida ne\'e tanba sei uza husi ' . $division->budgets()->count() . ' liña orsamentu!');
        }
        $division->delete();
        return back()->with('success', 'Divizaun susesu hamos!');
    }

    // ==========================================
    // 3. PROGRAMA (Programs)
    // ==========================================
    public function programs(Request $request)
    {
        $search = $request->input('search');
        $divisionId = $request->input('division_id');
        $query = Program::with(['division.direction'])->withCount(['subPrograms', 'budgets']);
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%");
            });
        }
        if ($divisionId) {
            $query->where('division_id', $divisionId);
        }
        $programs = $query->orderBy('code')->paginate(15)->withQueryString();
        $directions = Direction::where('is_active', true)->orderBy('code')->get();
        $divisions = Division::where('is_active', true)->orderBy('code')->get();
        return view('configurations.programs.index', compact('programs', 'directions', 'divisions', 'search', 'divisionId'));
    }

    public function storeProgram(Request $request)
    {
        $validated = $request->validate([
            'division_id' => 'nullable|exists:divisions,id',
            'code' => 'required|string|max:50|unique:programs,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        Program::create($validated);
        return back()->with('success', 'Programa foun susesu kria!');
    }

    public function updateProgram(Request $request, $id)
    {
        $program = Program::findOrFail($id);
        $validated = $request->validate([
            'division_id' => 'nullable|exists:divisions,id',
            'code' => ['required', 'string', 'max:50', Rule::unique('programs', 'code')->ignore($program->id)],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        $program->update($validated);
        return back()->with('success', 'Programa susesu atualiza!');
    }

    public function destroyProgram($id)
    {
        $program = Program::findOrFail($id);
        if ($program->subPrograms()->exists()) {
            return back()->with('error', 'La bele hamos Programa ida ne\'e tanba sei iha Sub Programa ' . $program->subPrograms()->count() . ' ne\'ebé ligadu!');
        }
        if ($program->budgets()->exists()) {
            return back()->with('error', 'La bele hamos Programa ida ne\'e tanba sei uza husi ' . $program->budgets()->count() . ' liña orsamentu!');
        }
        $program->delete();
        return back()->with('success', 'Programa susesu hamos!');
    }

    // ==========================================
    // 4. SUB PROGRAMA (Sub Programs)
    // ==========================================
    public function subPrograms(Request $request)
    {
        $search = $request->input('search');
        $programId = $request->input('program_id');
        $query = SubProgram::with(['program'])->withCount(['activities', 'budgets']);
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%");
            });
        }
        if ($programId) {
            $query->where('program_id', $programId);
        }
        $subPrograms = $query->orderBy('code')->paginate(15)->withQueryString();
        $programs = Program::where('is_active', true)->orderBy('code')->get();
        return view('configurations.sub_programs.index', compact('subPrograms', 'programs', 'search', 'programId'));
    }

    public function storeSubProgram(Request $request)
    {
        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'code' => 'required|string|max:50|unique:sub_programs,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        SubProgram::create($validated);
        return back()->with('success', 'Sub Programa foun susesu kria!');
    }

    public function updateSubProgram(Request $request, $id)
    {
        $subProgram = SubProgram::findOrFail($id);
        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'code' => ['required', 'string', 'max:50', Rule::unique('sub_programs', 'code')->ignore($subProgram->id)],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        $subProgram->update($validated);
        return back()->with('success', 'Sub Programa susesu atualiza!');
    }

    public function destroySubProgram($id)
    {
        $subProgram = SubProgram::findOrFail($id);
        if ($subProgram->activities()->exists()) {
            return back()->with('error', 'La bele hamos Sub Programa ida ne\'e tanba sei iha Atividade ' . $subProgram->activities()->count() . ' ne\'ebé ligadu!');
        }
        if ($subProgram->budgets()->exists()) {
            return back()->with('error', 'La bele hamos Sub Programa ida ne\'e tanba sei uza husi ' . $subProgram->budgets()->count() . ' liña orsamentu!');
        }
        $subProgram->delete();
        return back()->with('success', 'Sub Programa susesu hamos!');
    }

    // ==========================================
    // 5. ATIVIDADE (Activities)
    // ==========================================
    public function activities(Request $request)
    {
        $search = $request->input('search');
        $programId = $request->input('program_id');
        $subProgramId = $request->input('sub_program_id');
        $query = Activity::with(['subProgram.program'])->withCount('budgets');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%");
            });
        }
        if ($subProgramId) {
            $query->where('sub_program_id', $subProgramId);
        } elseif ($programId) {
            $query->whereHas('subProgram', fn($q) => $q->where('program_id', $programId));
        }
        $activities = $query->orderBy('code')->paginate(15)->withQueryString();
        $programs = Program::where('is_active', true)->orderBy('code')->get();
        $subPrograms = $programId 
            ? SubProgram::where('program_id', $programId)->where('is_active', true)->orderBy('code')->get()
            : SubProgram::where('is_active', true)->orderBy('code')->get();
        return view('configurations.activities.index', compact('activities', 'programs', 'subPrograms', 'search', 'programId', 'subProgramId'));
    }

    public function storeActivity(Request $request)
    {
        $validated = $request->validate([
            'sub_program_id' => 'required|exists:sub_programs,id',
            'code' => 'required|string|max:50|unique:activities,code',
            'name' => 'required|string',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        Activity::create($validated);
        return back()->with('success', 'Atividade foun susesu kria!');
    }

    public function updateActivity(Request $request, $id)
    {
        $activity = Activity::findOrFail($id);
        $validated = $request->validate([
            'sub_program_id' => 'required|exists:sub_programs,id',
            'code' => ['required', 'string', 'max:50', Rule::unique('activities', 'code')->ignore($activity->id)],
            'name' => 'required|string',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        $activity->update($validated);
        return back()->with('success', 'Atividade susesu atualiza!');
    }

    public function destroyActivity($id)
    {
        $activity = Activity::findOrFail($id);
        if ($activity->budgets()->exists()) {
            return back()->with('error', 'La bele hamos Atividade ida ne\'e tanba sei uza husi ' . $activity->budgets()->count() . ' liña orsamentu!');
        }
        $activity->delete();
        return back()->with('success', 'Atividade susesu hamos!');
    }

    // ==========================================
    // 6. KATEGORIA ORSAMENTU (Budget Categories)
    // ==========================================
    public function categories(Request $request)
    {
        $search = $request->input('search');
        $query = BudgetCategory::withCount(['rubrics', 'budgets']);
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%");
            });
        }
        $categories = $query->orderBy('code')->paginate(15)->withQueryString();
        return view('configurations.categories.index', compact('categories', 'search'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:budget_categories,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        BudgetCategory::create($validated);
        return back()->with('success', 'Kategoria Orsamentu foun susesu kria!');
    }

    public function updateCategory(Request $request, $id)
    {
        $category = BudgetCategory::findOrFail($id);
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('budget_categories', 'code')->ignore($category->id)],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        $category->update($validated);
        return back()->with('success', 'Kategoria Orsamentu susesu atualiza!');
    }

    public function destroyCategory($id)
    {
        $category = BudgetCategory::findOrFail($id);
        if ($category->rubrics()->exists()) {
            return back()->with('error', 'La bele hamos Kategoria ida ne\'e tanba sei iha Rúbrika ' . $category->rubrics()->count() . ' ne\'ebé ligadu!');
        }
        if ($category->budgets()->exists()) {
            return back()->with('error', 'La bele hamos Kategoria ida ne\'e tanba sei uza husi ' . $category->budgets()->count() . ' liña orsamentu!');
        }
        $category->delete();
        return back()->with('success', 'Kategoria Orsamentu susesu hamos!');
    }

    // ==========================================
    // 7. RUBRIKA (Budget Rubrics)
    // ==========================================
    public function rubrics(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('budget_category_id');
        $query = BudgetRubric::with(['category'])->withCount(['subRubrics', 'budgets']);
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%");
            });
        }
        if ($categoryId) {
            $query->where('budget_category_id', $categoryId);
        }
        $rubrics = $query->orderBy('code')->paginate(15)->withQueryString();
        $categories = BudgetCategory::where('is_active', true)->orderBy('code')->get();
        return view('configurations.rubrics.index', compact('rubrics', 'categories', 'search', 'categoryId'));
    }

    public function storeRubric(Request $request)
    {
        $validated = $request->validate([
            'budget_category_id' => 'required|exists:budget_categories,id',
            'code' => 'required|string|max:50|unique:budget_rubrics,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        BudgetRubric::create($validated);
        return back()->with('success', 'Rúbrika foun susesu kria!');
    }

    public function updateRubric(Request $request, $id)
    {
        $rubric = BudgetRubric::findOrFail($id);
        $validated = $request->validate([
            'budget_category_id' => 'required|exists:budget_categories,id',
            'code' => ['required', 'string', 'max:50', Rule::unique('budget_rubrics', 'code')->ignore($rubric->id)],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        $rubric->update($validated);
        return back()->with('success', 'Rúbrika susesu atualiza!');
    }

    public function destroyRubric($id)
    {
        $rubric = BudgetRubric::findOrFail($id);
        if ($rubric->subRubrics()->exists()) {
            return back()->with('error', 'La bele hamos Rúbrika ida ne\'e tanba sei iha Sub Rúbrika ' . $rubric->subRubrics()->count() . ' ne\'ebé ligadu!');
        }
        if ($rubric->budgets()->exists()) {
            return back()->with('error', 'La bele hamos Rúbrika ida ne\'e tanba sei uza husi ' . $rubric->budgets()->count() . ' liña orsamentu!');
        }
        $rubric->delete();
        return back()->with('success', 'Rúbrika susesu hamos!');
    }

    // ==========================================
    // 8. SUB RUBRIKA (Budget Sub Rubrics)
    // ==========================================
    public function subRubrics(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('budget_category_id');
        $rubricId = $request->input('budget_rubric_id');
        $query = BudgetSubRubric::with(['rubric.category'])->withCount('budgets');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%");
            });
        }
        if ($rubricId) {
            $query->where('budget_rubric_id', $rubricId);
        } elseif ($categoryId) {
            $query->whereHas('rubric', fn($q) => $q->where('budget_category_id', $categoryId));
        }
        $subRubrics = $query->orderBy('code')->paginate(15)->withQueryString();
        $categories = BudgetCategory::where('is_active', true)->orderBy('code')->get();
        $rubrics = $categoryId 
            ? BudgetRubric::where('budget_category_id', $categoryId)->where('is_active', true)->orderBy('code')->get()
            : BudgetRubric::where('is_active', true)->orderBy('code')->get();
        return view('configurations.sub_rubrics.index', compact('subRubrics', 'categories', 'rubrics', 'search', 'categoryId', 'rubricId'));
    }

    public function storeSubRubric(Request $request)
    {
        $validated = $request->validate([
            'budget_rubric_id' => 'required|exists:budget_rubrics,id',
            'code' => 'required|string|max:50|unique:budget_sub_rubrics,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        BudgetSubRubric::create($validated);
        return back()->with('success', 'Sub Rúbrika foun susesu kria!');
    }

    public function updateSubRubric(Request $request, $id)
    {
        $subRubric = BudgetSubRubric::findOrFail($id);
        $validated = $request->validate([
            'budget_rubric_id' => 'required|exists:budget_rubrics,id',
            'code' => ['required', 'string', 'max:50', Rule::unique('budget_sub_rubrics', 'code')->ignore($subRubric->id)],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        $subRubric->update($validated);
        return back()->with('success', 'Sub Rúbrika susesu atualiza!');
    }

    public function destroySubRubric($id)
    {
        $subRubric = BudgetSubRubric::findOrFail($id);
        if ($subRubric->budgets()->exists()) {
            return back()->with('error', 'La bele hamos Sub Rúbrika ida ne\'e tanba sei uza husi ' . $subRubric->budgets()->count() . ' liña orsamentu!');
        }
        $subRubric->delete();
        return back()->with('success', 'Sub Rúbrika susesu hamos!');
    }

    // ==========================================
    // 9. TINAN FISKÁL (Fiscal Years)
    // ==========================================
    public function fiscalYears(Request $request)
    {
        $search = $request->input('search');
        $query = FiscalYear::withCount('budgets');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('year', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%");
            });
        }
        $fiscalYears = $query->orderBy('year', 'desc')->paginate(15)->withQueryString();
        return view('configurations.fiscal_years.index', compact('fiscalYears', 'search'));
    }

    public function storeFiscalYear(Request $request)
    {
        $validated = $request->validate([
            'year' => 'required|integer|min:2000|max:2099|unique:fiscal_years,year',
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,closed,planned',
        ]);
        FiscalYear::create($validated);
        return back()->with('success', 'Tinan Fiskál foun susesu kria!');
    }

    public function updateFiscalYear(Request $request, $id)
    {
        $fiscalYear = FiscalYear::findOrFail($id);
        $validated = $request->validate([
            'year' => ['required', 'integer', 'min:2000', 'max:2099', Rule::unique('fiscal_years', 'year')->ignore($fiscalYear->id)],
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,closed,planned',
        ]);
        $fiscalYear->update($validated);
        return back()->with('success', 'Tinan Fiskál susesu atualiza!');
    }

    public function destroyFiscalYear($id)
    {
        $fiscalYear = FiscalYear::findOrFail($id);
        if ($fiscalYear->budgets()->exists()) {
            return back()->with('error', 'La bele hamos Tinan Fiskál ida ne\'e tanba sei iha ' . $fiscalYear->budgets()->count() . ' liña orsamentu ne\'ebé ligadu!');
        }
        $fiscalYear->delete();
        return back()->with('success', 'Tinan Fiskál susesu hamos!');
    }

    // ==========================================
    // 10. STATUS (Budget Statuses)
    // ==========================================
    public function statuses(Request $request)
    {
        $search = $request->input('search');
        $query = BudgetStatus::withCount('budgets');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        $statuses = $query->orderBy('id')->paginate(15)->withQueryString();
        return view('configurations.statuses.index', compact('statuses', 'search'));
    }

    public function storeStatus(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:budget_statuses,code',
            'name' => 'required|string|max:255',
            'label' => 'nullable|string|max:255',
            'badge_color' => 'required|string|in:primary,secondary,success,danger,warning,info,dark',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['is_active'] = $request->has('is_active');
        $validated['label'] = $validated['label'] ?: $validated['name'];
        BudgetStatus::create($validated);
        return back()->with('success', 'Status foun susesu kria!');
    }

    public function updateStatus(Request $request, $id)
    {
        $status = BudgetStatus::findOrFail($id);
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('budget_statuses', 'code')->ignore($status->id)],
            'name' => 'required|string|max:255',
            'label' => 'nullable|string|max:255',
            'badge_color' => 'required|string|in:primary,secondary,success,danger,warning,info,dark',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['is_active'] = $request->has('is_active');
        $validated['label'] = $validated['label'] ?: $validated['name'];
        $status->update($validated);
        return back()->with('success', 'Status susesu atualiza!');
    }

    public function destroyStatus($id)
    {
        $status = BudgetStatus::findOrFail($id);
        if ($status->budgets()->exists()) {
            return back()->with('error', 'La bele hamos Status ida ne\'e tanba sei uza husi ' . $status->budgets()->count() . ' liña orsamentu!');
        }
        $status->delete();
        return back()->with('success', 'Status susesu hamos!');
    }

    // ==========================================
    // 11. FONTES FINANSAMENTO (Funding Sources)
    // ==========================================
    public function fundingSources(Request $request)
    {
        $search = $request->input('search');
        $query = FundingSource::withCount('budgets');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%");
            });
        }
        $fundingSources = $query->orderBy('code')->paginate(15)->withQueryString();
        return view('configurations.funding_sources.index', compact('fundingSources', 'search'));
    }

    public function storeFundingSource(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:funding_sources,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        FundingSource::create($validated);
        return back()->with('success', 'Fonte Finansamentu foun susesu kria!');
    }

    public function updateFundingSource(Request $request, $id)
    {
        $fundingSource = FundingSource::findOrFail($id);
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('funding_sources', 'code')->ignore($fundingSource->id)],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        $fundingSource->update($validated);
        return back()->with('success', 'Fonte Finansamentu susesu atualiza!');
    }

    public function destroyFundingSource($id)
    {
        $fundingSource = FundingSource::findOrFail($id);
        if ($fundingSource->budgets()->exists()) {
            return back()->with('error', 'La bele hamos Fonte Finansamentu ida ne\'e tanba sei uza husi ' . $fundingSource->budgets()->count() . ' liña orsamentu!');
        }
        $fundingSource->delete();
        return back()->with('success', 'Fonte Finansamentu susesu hamos!');
    }

    // ==========================================
    // 12. LOKAL IMPLEMENTASAUN (Locations)
    // ==========================================
    public function locations(Request $request)
    {
        $search = $request->input('search');
        $query = ImplementationLocation::withCount('budgets');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('full_name', 'like', "%{$search}%");
            });
        }
        $locations = $query->orderBy('code')->paginate(15)->withQueryString();
        return view('configurations.locations.index', compact('locations', 'search'));
    }

    public function storeLocation(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:implementation_locations,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        ImplementationLocation::create($validated);
        return back()->with('success', 'Lokal Implementasaun foun susesu kria!');
    }

    public function updateLocation(Request $request, $id)
    {
        $location = ImplementationLocation::findOrFail($id);
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('implementation_locations', 'code')->ignore($location->id)],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        $validated['is_active'] = $request->has('is_active');
        $location->update($validated);
        return back()->with('success', 'Lokal Implementasaun susesu atualiza!');
    }

    public function destroyLocation($id)
    {
        $location = ImplementationLocation::findOrFail($id);
        if ($location->budgets()->exists()) {
            return back()->with('error', 'La bele hamos Lokal Implementasaun ida ne\'e tanba sei uza husi ' . $location->budgets()->count() . ' liña orsamentu!');
        }
        $location->delete();
        return back()->with('success', 'Lokal Implementasaun susesu hamos!');
    }
}
