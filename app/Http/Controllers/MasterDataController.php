<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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

class MasterDataController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->input('tab', 'directions');

        $directions = Direction::withCount('divisions')->orderBy('code')->get();
        $divisions = Division::with('direction')->orderBy('code')->get();
        $programs = Program::withCount('subPrograms')->orderBy('code')->get();
        $subPrograms = SubProgram::with(['program', 'activities'])->orderBy('code')->get();
        $activities = Activity::with('subProgram.program')->orderBy('code')->get();
        $fundingSources = FundingSource::orderBy('code')->get();
        $categories = BudgetCategory::withCount('rubrics')->orderBy('code')->get();
        $rubrics = BudgetRubric::with(['category', 'subRubrics'])->orderBy('code')->get();
        $subRubrics = BudgetSubRubric::with('rubric.category')->orderBy('code')->get();
        $locations = ImplementationLocation::orderBy('code')->get();

        return view('masters.index', compact(
            'tab', 'directions', 'divisions', 'programs', 'subPrograms',
            'activities', 'fundingSources', 'categories', 'rubrics',
            'subRubrics', 'locations'
        ));
    }

    public function storeDirection(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:directions,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        Direction::create($validated);
        return back()->with('success', 'Diresaun foun susesu kria!');
    }

    public function storeDivision(Request $request)
    {
        $validated = $request->validate([
            'direction_id' => 'required|exists:directions,id',
            'code' => 'required|string|max:50|unique:divisions,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        Division::create($validated);
        return back()->with('success', 'Divizaun foun susesu kria!');
    }

    public function storeProgram(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:programs,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        Program::create($validated);
        return back()->with('success', 'Programa foun susesu kria!');
    }

    public function storeActivity(Request $request)
    {
        $validated = $request->validate([
            'sub_program_id' => 'required|exists:sub_programs,id',
            'code' => 'required|string|max:50|unique:activities,code',
            'name' => 'required|string',
            'description' => 'nullable|string',
        ]);
        $validated['full_name'] = $validated['code'] . ': ' . $validated['name'];
        Activity::create($validated);
        return back()->with('success', 'Atividade foun susesu kria!');
    }
}
