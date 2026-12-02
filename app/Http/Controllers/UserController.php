<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Direction;
use App\Models\Division;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['role', 'direction', 'division']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('username', 'like', "%{$s}%");
            });
        }

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        $users = $query->orderBy('name')->paginate(20)->withQueryString();
        $roles = Role::all();
        $directions = Direction::where('is_active', true)->get();
        $divisions = Division::where('is_active', true)->get();

        return view('users.index', compact('users', 'roles', 'directions', 'divisions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role_id' => 'required|exists:roles,id',
            'direction_id' => 'nullable|exists:directions,id',
            'division_id' => 'nullable|exists:divisions,id',
            'phone' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        AuditLog::create([
            'table_name' => 'users',
            'record_id' => $user->id,
            'action' => 'CREATE',
            'column_name' => 'account',
            'old_value' => null,
            'new_value' => "User {$user->username} ({$user->email})",
            'reason' => 'Kria utilizador foun',
            'ip_address' => $request->ip(),
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('users.index')->with('success', "Utilizador {$user->name} susesu kria!");
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role_id' => 'required|exists:roles,id',
            'direction_id' => 'nullable|exists:directions,id',
            'division_id' => 'nullable|exists:divisions,id',
            'phone' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        AuditLog::create([
            'table_name' => 'users',
            'record_id' => $user->id,
            'action' => 'UPDATE',
            'column_name' => 'account',
            'old_value' => null,
            'new_value' => "Atualiza konta {$user->username}",
            'reason' => 'Atualiza dadus utilizador',
            'ip_address' => $request->ip(),
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('users.index')->with('success', "Utilizador {$user->name} susesu atualiza!");
    }

    public function toggleStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Ita la bele halo inativu ita nia konta rasik.');
        }

        $oldStatus = $user->status;
        $user->status = $user->status === 'active' ? 'inactive' : 'active';
        $user->save();

        AuditLog::create([
            'table_name' => 'users',
            'record_id' => $user->id,
            'action' => 'UPDATE',
            'column_name' => 'status',
            'old_value' => $oldStatus,
            'new_value' => $user->status,
            'reason' => 'Muda status ativu/inativu konta',
            'ip_address' => $request->ip(),
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', "Status konta {$user->name} agora dadaun {$user->status}.");
    }

    public function destroy(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Ita la bele hamoos ita nia konta rasik!');
        }

        if ($user->username === 'superadmin' || $user->id === 1) {
            return back()->with('error', 'Konta Superadmin Prinsipál la bele hamoos!');
        }

        try {
            $userName = $user->name;
            $userUsername = $user->username;
            $user->delete();

            AuditLog::create([
                'table_name' => 'users',
                'record_id' => $id,
                'action' => 'DELETE',
                'column_name' => 'account',
                'old_value' => "User {$userName} ({$userUsername})",
                'new_value' => null,
                'reason' => 'Hamoos konta utilizador',
                'ip_address' => $request->ip(),
                'user_id' => Auth::id(),
            ]);

            return redirect()->route('users.index')->with('success', "Utilizador {$userName} susesu hamoos!");
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', "La bele hamoos utilizador {$user->name} tanba iha ona istóriku transasaun finanseira ka rejistu auditoria ne'ebé relasiona. Ita bele desativa de'it konta ne'e.");
        }
    }
}
