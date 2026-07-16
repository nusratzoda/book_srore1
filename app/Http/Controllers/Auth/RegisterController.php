<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'required' => 'Ин майдон ҳатмист.',
            'email' => 'Суроғаи почтаи электронӣ дуруст нест.',
            'unique' => 'Ин почтаи электронӣ аллакай сабт шудааст.',
            'min' => 'Парол бояд аз 6 ҳарф кам набошад.',
            'confirmed' => 'Такрори парол мувофиқат намекунад.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'balance' => 0,
            'is_admin' => false,
        ]);

        Auth::login($user);

        return redirect()->route('cabinet.index')->with('status', 'Хуш омадед ба мағозаи китобҳо!');
    }
}
