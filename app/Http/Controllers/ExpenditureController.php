<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expenditure;
use App\Models\ExpenditureDocument;
use App\Models\Obligation;
use App\Models\Commitment;
use App\Models\Budget;
use App\Models\TransactionLog;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ExpenditureController extends Controller
{
    public function index(Request $request)
    {
        $query = Expenditure::with(['budget.direction', 'obligation', 'commitment', 'documents', 'creator']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function($q) use ($s) {
                $q->where('voucher_number', 'like', "%{$s}%")
                  ->orWhere('recipient_name', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }

        if ($request->filled('payment_type')) {
            $query->where('payment_type', $request->payment_type);
        }

        $expenditures = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        $obligations = Obligation::where('status', 'APPROVED')->with(['budget', 'commitment'])->get();
        $budgets = Budget::where('final_allocation', '>', 0)->with(['direction', 'division'])->get();

        return view('finance.expenditures.index', compact('expenditures', 'obligations', 'budgets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'payment_type' => 'required|in:NORMAL,DIRECT',
            'budget_id' => 'required|exists:budgets,id',
            'obligation_id' => 'required_if:payment_type,NORMAL|nullable|exists:obligations,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'recipient_name' => 'required|string|max:255',
            'payment_method' => 'required|string|in:BANK_TRANSFER,PETTY_CASH,CHECK,TREASURY_ORDER',
            'description' => 'required|string',
            'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'document_type' => 'nullable|string',
            'document_number' => 'nullable|string',
        ]);

        $budget = Budget::findOrFail($validated['budget_id']);
        $obligation = null;
        $commitment = null;

        if ($validated['payment_type'] === 'NORMAL' && !empty($validated['obligation_id'])) {
            $obligation = Obligation::with('commitment')->findOrFail($validated['obligation_id']);
            $commitment = $obligation->commitment;

            // Validate against obligation amount
            $alreadyPaid = Expenditure::where('obligation_id', $obligation->id)
                ->where('status', 'PAID')
                ->sum('amount');

            if (($alreadyPaid + (float)$validated['amount']) > (float)$obligation->amount) {
                $available = $obligation->amount - $alreadyPaid;
                return back()->withErrors([
                    'amount' => "Valor pagamentu (\${$validated['amount']}) liu saldo obligasaun disponivel (\${$available})."
                ])->withInput();
            }
        }

        DB::beginTransaction();
        try {
            $voucherNumber = 'VCH-' . date('Y') . '-' . str_pad(Expenditure::count() + 1, 5, '0', STR_PAD_LEFT);

            $expenditure = Expenditure::create([
                'budget_id' => $budget->id,
                'obligation_id' => $obligation ? $obligation->id : null,
                'commitment_id' => $commitment ? $commitment->id : null,
                'voucher_number' => $voucherNumber,
                'payment_type' => $validated['payment_type'],
                'amount' => $validated['amount'],
                'payment_date' => $validated['payment_date'],
                'recipient_name' => $validated['recipient_name'],
                'description' => $validated['description'],
                'payment_method' => $validated['payment_method'],
                'status' => 'PAID',
                'created_by' => Auth::id(),
                'approved_by' => Auth::id(),
            ]);

            // Handle file upload if present
            if ($request->hasFile('document')) {
                $file = $request->file('document');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('expenditure_docs', $filename, 'public');

                ExpenditureDocument::create([
                    'expenditure_id' => $expenditure->id,
                    'document_type' => $request->input('document_type', 'INVOICE'),
                    'document_number' => $request->input('document_number'),
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_size' => $file->getSize(),
                    'uploaded_by' => Auth::id(),
                ]);
            }

            // Update budget paid_expenditure and recalculate
            $amountBefore = $budget->paid_expenditure;
            $budget->paid_expenditure = (float)$budget->paid_expenditure + (float)$validated['amount'];
            $budget->recalculate();
            $budget->save();

            // Transaction log
            TransactionLog::create([
                'budget_id' => $budget->id,
                'transaction_type' => 'EXPENDITURE',
                'reference_type' => Expenditure::class,
                'reference_id' => $expenditure->id,
                'amount_before' => $amountBefore,
                'amount_change' => $validated['amount'],
                'amount_after' => $budget->paid_expenditure,
                'notes' => "Rejistu Gasta/Pagamentu {$voucherNumber} ({$validated['payment_type']}) ba {$validated['recipient_name']}",
                'user_id' => Auth::id(),
            ]);

            AuditLog::create([
                'table_name' => 'expenditures',
                'record_id' => $expenditure->id,
                'action' => 'CREATE',
                'column_name' => 'amount',
                'old_value' => null,
                'new_value' => (string)$validated['amount'],
                'reason' => 'Pagamentu efetuadu ho voucher ' . $voucherNumber,
                'ip_address' => $request->ip(),
                'user_id' => Auth::id(),
            ]);

            DB::commit();
            return redirect()->route('expenditures.index')
                ->with('success', "Pagamentu {$voucherNumber} susesu prosesa no kór dezenpeñu atualizadu!");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erru bainhira prosesa pagamentu: ' . $e->getMessage())->withInput();
        }
    }

    public function reversal(Request $request, $id)
    {
        $request->validate([
            'reversal_reason' => 'required|string|min:10',
        ]);

        $expenditure = Expenditure::with('budget')->findOrFail($id);

        if (!Auth::user()->isAdmin()) {
            abort(403, 'Apenas Administrador ka Superadmin bele halo reversal pagamentu.');
        }

        DB::beginTransaction();
        try {
            $budget = $expenditure->budget;
            $amountReversed = $expenditure->amount;

            $expenditure->status = 'REVERSED';
            $expenditure->reversal_reason = $request->reversal_reason;
            $expenditure->save();

            // Reverse amount on budget
            $amountBefore = $budget->paid_expenditure;
            $budget->paid_expenditure = (float)$budget->paid_expenditure - (float)$amountReversed;
            $budget->recalculate();
            $budget->save();

            // Logs
            TransactionLog::create([
                'budget_id' => $budget->id,
                'transaction_type' => 'REVERSAL',
                'reference_type' => Expenditure::class,
                'reference_id' => $expenditure->id,
                'amount_before' => $amountBefore,
                'amount_change' => -$amountReversed,
                'amount_after' => $budget->paid_expenditure,
                'notes' => 'Reversal pagamentu voucher ' . $expenditure->voucher_number . ': ' . $request->reversal_reason,
                'user_id' => Auth::id(),
            ]);

            AuditLog::create([
                'table_name' => 'expenditures',
                'record_id' => $expenditure->id,
                'action' => 'REVERSE',
                'column_name' => 'status',
                'old_value' => 'PAID',
                'new_value' => 'REVERSED',
                'reason' => $request->reversal_reason,
                'ip_address' => $request->ip(),
                'user_id' => Auth::id(),
            ]);

            DB::commit();
            return back()->with('success', "Pagamentu {$expenditure->voucher_number} susesu anula/reverte.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erru durante reversal: ' . $e->getMessage());
        }
    }
}
