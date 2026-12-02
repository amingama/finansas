<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commitment;
use App\Models\Budget;
use App\Models\TransactionLog;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CommitmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Commitment::with(['budget.direction', 'budget.division', 'creator', 'approver']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function($q) use ($s) {
                $q->where('commitment_number', 'like', "%{$s}%")
                  ->orWhere('cpv_reference', 'like', "%{$s}%")
                  ->orWhere('vendor_name', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $commitments = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        $budgets = Budget::where('remaining_budget', '>', 0)->with(['direction', 'division'])->get();

        return view('finance.commitments.index', compact('commitments', 'budgets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'budget_id' => 'required|exists:budgets,id',
            'cpv_reference' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0.01',
            'commitment_date' => 'required|date',
            'vendor_name' => 'nullable|string|max:255',
            'description' => 'required|string',
        ]);

        $budget = Budget::findOrFail($validated['budget_id']);

        // Financial control: Commitment cannot exceed remaining budget
        if ((float)$validated['amount'] > (float)$budget->remaining_budget) {
            return back()->withErrors([
                'amount' => "Valor komprimisu (\${$validated['amount']}) liu osan restu ne'ebé disponível (\${$budget->remaining_budget})."
            ])->withInput();
        }

        DB::beginTransaction();
        try {
            $number = 'CPV-' . date('Y') . '-' . str_pad(Commitment::count() + 1, 5, '0', STR_PAD_LEFT);

            $commitment = Commitment::create([
                'budget_id' => $budget->id,
                'commitment_number' => $number,
                'cpv_reference' => $validated['cpv_reference'],
                'amount' => $validated['amount'],
                'commitment_date' => $validated['commitment_date'],
                'vendor_name' => $validated['vendor_name'],
                'description' => $validated['description'],
                'status' => 'APPROVED',
                'created_by' => Auth::id(),
                'approved_by' => Auth::id(),
            ]);

            // Update budget commitment and recalculate
            $amountBefore = $budget->commitment;
            $budget->commitment = (float)$budget->commitment + (float)$validated['amount'];
            $budget->recalculate();
            $budget->save();

            // Log Transaction
            TransactionLog::create([
                'budget_id' => $budget->id,
                'transaction_type' => 'COMMITMENT',
                'reference_type' => Commitment::class,
                'reference_id' => $commitment->id,
                'amount_before' => $amountBefore,
                'amount_change' => $validated['amount'],
                'amount_after' => $budget->commitment,
                'notes' => "Rejistu Komprimisu foun {$number} (Ref: {$commitment->cpv_reference})",
                'user_id' => Auth::id(),
            ]);

            AuditLog::create([
                'table_name' => 'commitments',
                'record_id' => $commitment->id,
                'action' => 'CREATE',
                'column_name' => 'amount',
                'old_value' => null,
                'new_value' => (string)$validated['amount'],
                'reason' => 'Rejistu Komprimisu (CPV) ba orsamentu NO ' . $budget->excel_no,
                'ip_address' => $request->ip(),
                'user_id' => Auth::id(),
            ]);

            DB::commit();
            return redirect()->route('commitments.index')
                ->with('success', "Komprimisu {$number} susesu rejista no halo dedusaun automatika ba osan restu.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erru bainhira rejista komprimisu: ' . $e->getMessage())->withInput();
        }
    }
}
