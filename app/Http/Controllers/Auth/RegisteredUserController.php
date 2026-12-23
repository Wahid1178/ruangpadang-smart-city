<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('pages.auth.register');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role'     => ['nullable', 'in:wisatawan,mitra'],
        ]);

        $userData = [
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ];

        // Simpan role jika kolom `role` ada di tabel `users`
        if (Schema::hasColumn('users', 'role')) {
            $userData['role'] = $validated['role'] ?? 'wisatawan';
        }

        $user = User::create($userData);

        Auth::login($user);

        if (($user->role ?? '') === 'mitra') {
            return redirect()->route('mitra.event.index');
        }

        return redirect()->route('home');
    }
}
