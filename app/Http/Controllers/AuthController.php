<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\AuditLog;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Favor hatama email ka username.',
            'password.required' => 'Favor hatama password.',
        ]);

        $loginField = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $authAttempt = [
            $loginField => $credentials['login'],
            'password' => $credentials['password'],
        ];

        $remember = $request->boolean('remember');

        if (Auth::attempt($authAttempt, $remember)) {
            $user = Auth::user();

            if ($user->status !== 'active') {
                Auth::logout();
                return back()->withErrors(['login' => 'Konta utilizador deskonforme ka inativu. Favor kontaktu Superadmin.'])->withInput();
            }

            $request->session()->regenerate();

            // Log login event in audit log
            AuditLog::create([
                'table_name' => 'users',
                'record_id' => $user->id,
                'action' => 'LOGIN',
                'column_name' => 'session',
                'old_value' => null,
                'new_value' => 'Login susesu',
                'reason' => 'Utilizador halo login iha sistema',
                'ip_address' => $request->ip(),
                'user_id' => $user->id,
            ]);

            return redirect()->intended(route('dashboard'))->with('success', 'Benvindu mai Sistema Gestan Finansas no Orsamentu, ' . $user->name);
        }

        return back()->withErrors([
            'login' => 'Kredensiál login la válidu ka password sala.',
        ])->onlyInput('login');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            AuditLog::create([
                'table_name' => 'users',
                'record_id' => Auth::id(),
                'action' => 'LOGOUT',
                'column_name' => 'session',
                'old_value' => 'Active',
                'new_value' => 'Closed',
                'reason' => 'Utilizador halo logout husi sistema',
                'ip_address' => $request->ip(),
                'user_id' => Auth::id(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'Ita halo ona logout ho susesu.');
    }

    public function changePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Favor hatama password atual.',
            'new_password.required' => 'Favor hatama password foun.',
            'new_password.min' => 'Password foun tenke mínimu karater 6.',
            'new_password.confirmed' => 'Konfirmasaun password foun la hanesan.',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password atual sala. Favor koko fali.']);
        }

        $user->password = Hash::make($validated['new_password']);
        $user->save();

        AuditLog::create([
            'table_name' => 'users',
            'record_id' => $user->id,
            'action' => 'UPDATE',
            'column_name' => 'password',
            'old_value' => '***',
            'new_value' => '***',
            'reason' => 'Utilizador troka password rasik husi sistema',
            'ip_address' => $request->ip(),
            'user_id' => $user->id,
        ]);

        return back()->with('success', 'Ita-nia password konsege atualiza ho susesu!');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'remove_avatar' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Favor hatama naran kompletu.',
            'avatar.image' => 'Arkivu tenke fotografia / imajen.',
            'avatar.max' => 'Tamanhu fotografia labele liu 5MB.',
        ]);

        $oldAvatar = $user->avatar;

        if ($request->boolean('remove_avatar')) {
            if ($oldAvatar && Storage::disk('public')->exists($oldAvatar)) {
                Storage::disk('public')->delete($oldAvatar);
            }
            $user->avatar = null;
        } elseif ($request->hasFile('avatar')) {
            if ($oldAvatar && Storage::disk('public')->exists($oldAvatar)) {
                Storage::disk('public')->delete($oldAvatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->name = $validated['name'];
        $user->phone = $validated['phone'] ?? null;
        $user->save();

        AuditLog::create([
            'table_name' => 'users',
            'record_id' => $user->id,
            'action' => 'UPDATE',
            'column_name' => 'profile',
            'old_value' => null,
            'new_value' => 'Atualiza perfil no foto',
            'reason' => 'Utilizador atualiza perfil no foto rasik',
            'ip_address' => $request->ip(),
            'user_id' => $user->id,
        ]);

        return back()->with('success', 'Perfil no foto konsege atualiza ho susesu!');
    }
}
