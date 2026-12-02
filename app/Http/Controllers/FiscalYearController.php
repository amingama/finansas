<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FiscalYear;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class FiscalYearController extends Controller
{
    public function index()
    {
        $fiscalYears = FiscalYear::withCount('budgets')->orderBy('year', 'desc')->get();
        return view('fiscal_years.index', compact('fiscalYears'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'year' => 'required|integer|digits:4|unique:fiscal_years,year',
            'title' => 'required|string|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,closed,planned',
        ]);

        $fy = FiscalYear::create($validated);

        AuditLog::create([
            'table_name' => 'fiscal_years',
            'record_id' => $fy->id,
            'action' => 'CREATE',
            'column_name' => 'year',
            'old_value' => null,
            'new_value' => (string)$fy->year,
            'reason' => 'Kria tinan fiskál foun: ' . $fy->title,
            'ip_address' => $request->ip(),
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('fiscal-years.index')->with('success', "Tinan Fiskál {$fy->year} susesu kria!");
    }

    public function setCurrent(Request $request, $id)
    {
        $fy = FiscalYear::findOrFail($id);
        FiscalYear::query()->update(['is_current' => false]);
        $fy->is_current = true;
        $fy->status = 'active';
        $fy->save();

        AuditLog::create([
            'table_name' => 'fiscal_years',
            'record_id' => $fy->id,
            'action' => 'UPDATE',
            'column_name' => 'is_current',
            'old_value' => 'false',
            'new_value' => 'true',
            'reason' => 'Hili tinan fiskál ativu prinsipal: ' . $fy->year,
            'ip_address' => $request->ip(),
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', "Tinan Fiskál {$fy->year} agora dadaun sai tinan fiskál ativu!");
    }

    public function close(Request $request, $id)
    {
        $fy = FiscalYear::findOrFail($id);
        $fy->status = 'closed';
        $fy->is_current = false;
        $fy->save();

        AuditLog::create([
            'table_name' => 'fiscal_years',
            'record_id' => $fy->id,
            'action' => 'UPDATE',
            'column_name' => 'status',
            'old_value' => 'active',
            'new_value' => 'closed',
            'reason' => 'Taka tinan fiskál ' . $fy->year,
            'ip_address' => $request->ip(),
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', "Tinan Fiskál {$fy->year} taka ona (Closed). Dadus orsamentu sei protejidu husi alterasaun sem autorizasaun.");
    }
}
