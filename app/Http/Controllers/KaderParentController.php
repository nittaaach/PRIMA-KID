<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class KaderParentController extends Controller
{
    /**
     * Show the form for Kader to register a new Parent.
     */
    public function create()
    {
        $posyandus = \App\Models\Posyandu::all();
        return view('kader.parents.create', compact('posyandus'));
    }

    /**
     * Handle the registration of a new Parent by Kader.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:20'],
            'number_of_children' => ['required', 'integer', 'min:1'],
            'parent_type' => ['required', 'in:ayah,ibu'],
            'blood_type' => ['nullable', 'in:A,B,AB,O'],
            'posyandu_id' => ['required', 'exists:posyandus,id'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'number_of_children' => $validated['number_of_children'],
            'parent_type' => $validated['parent_type'],
            'blood_type' => $validated['blood_type'] ?? null,
            'posyandu_id' => $validated['posyandu_id'],
            'password' => Hash::make($validated['password']),
            'role' => 'ortu', // Force role to parent
        ]);

        return redirect('/kader/dashboard')->with('success', 'Akun Orang Tua berhasil dibuat!');
    }
}
