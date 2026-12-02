<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AuditLog;
use App\Models\TransactionLog;
use App\Models\User;

class AuditTrailController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->input('tab', 'audit');

        $users = User::orderBy('name')->get();

        if ($tab === 'transactions') {
            $query = TransactionLog::with(['budget.direction', 'budget.division', 'user']);

            if ($request->filled('transaction_type')) {
                $query->where('transaction_type', $request->transaction_type);
            }
            if ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }

            $transactions = $query->orderBy('created_at', 'desc')->paginate(30)->withQueryString();
            $audits = collect();
        } else {
            $query = AuditLog::with('user');

            if ($request->filled('action')) {
                $query->where('action', $request->action);
            }
            if ($request->filled('table_name')) {
                $query->where('table_name', $request->table_name);
            }
            if ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }

            $audits = $query->orderBy('created_at', 'desc')->paginate(30)->withQueryString();
            $transactions = collect();
        }

        return view('audit.index', compact('tab', 'audits', 'transactions', 'users'));
    }
}
