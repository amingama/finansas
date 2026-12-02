<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obligation;
use App\Models\Commitment;
use App\Models\Budget;
use App\Models\TransactionLog;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ObligationController extends Controller
{
    public function index(Request $request)
    {
        $query = Obligation::with(['budget.direction', 'commitment', 'creator', 'approver']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function($q) use ($s) {
                $q->where('obligation_number', 'like', "%{$s}%")
                  ->orWhere('contract_reference', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }

        $obligations = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        $commitments = Commitment::where('status', 'APPROVED')->with('budget')->get();

        return view('finance.obligations.index', compact('obligations', 'commitments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'commitment_id' => 'required|exists:commitments,id',
            'contract_reference' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0.01',
            'obligation_date' => 'required|date',
            'description' => 'required|string',
        ]);

        $commitment = Commitment::with('budget')->findOrFail($validated['commitment_id']);
        $budget = $commitment->budget;

        // Validation against commitment amount
        $existingObligations = Obligation::where('commitment_id', $commitment->id)
            ->where('status', '!=', 'CANCELLED')
            ->sum('amount');

        if (($existingObligations + (float)$validated['amount']) > (float)$commitment->amount) {
            $available = $commitment->amount - $existingObligations;
            return back()->withErrors([
                'amount' => "Valor obligasaun (\${$validated['amount']}) liu saldo komprimisu ne'ebé disponível (\${$available})."
            ])->withInput();
        }

        DB::beginTransaction();
        try {
            $number = 'OBL-' . date('Y') . '-' . str_pad(Obligation::count() + 1, 5, '0', STR_PAD_LEFT);

            $obligation = Obligation::create([
                'budget_id' => $budget->id,
                'commitment_id' => $commitment->id,
                'obligation_number' => $number,
                'contract_reference' => $validated['contract_reference'],
                'amount' => $validated['amount'],
                'obligation_date' => $validated['obligation_date'],
                'description' => $validated['description'],
                'status' => 'APPROVED',
                'created_by' => Auth::id(),
                'approved_by' => Auth::id(),
            ]);

            // Update budget obligation
            $amountBefore = $budget->obligation;
            $budget->obligation = (float)$budget->obligation + (float)$validated['amount'];
            $budget->recalculate();
            $budget->save();

            // Transaction log
            TransactionLog::create([
                'budget_id' => $budget->id,
                'transaction_type' => 'OBLIGATION',
                'reference_type' => Obligation::class,
                'reference_id' => $obligation->id,
                'amount_before' => $amountBefore,
                'amount_change' => $validated['amount'],
                'amount_after' => $budget->obligation,
                'notes' => "Rejistu Obligasaun foun {$number} (Kontratu: {$obligation->contract_reference})",
                'user_id' => Auth::id(),
            ]);

            AuditLog::create([
                'table_name' => 'obligations',
                'record_id' => $obligation->id,
                'action' => 'CREATE',
                'column_name' => 'amount',
                'old_value' => null,
                'new_value' => (string)$validated['amount'],
                'reason' => 'Rejistu Obligasaun ba Komprimisu ' . $commitment->commitment_number,
                'ip_address' => $request->ip(),
                'user_id' => Auth::id(),
            ]);

            DB::commit();
            return redirect()->route('obligations.index')
                ->with('success', "Obligasaun {$number} susesu rejista.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erru bainhira rejista obligasaun: ' . $e->getMessage())->withInput();
        }
    }
}
