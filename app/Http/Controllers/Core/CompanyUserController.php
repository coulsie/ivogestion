<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CompanyUserController extends Controller
{
    public function index()
    {
        $company = Auth::user()->company;
        $users = User::with('roles')
            ->where('company_id', $company->id)
            ->orderBy('name')
            ->get();

        return view('settings.users', compact('users', 'company'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:191',
            'email'    => 'required|email|unique:users,email',
            'fonction' => 'nullable|string|max:100',
            'role'     => 'required|in:gerant,comptable,rh,marches',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'company_id' => Auth::user()->company_id,
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'fonction'   => $validated['fonction'],
            'password'   => Hash::make($validated['password']),
            'is_active'  => true,
        ]);

        $user->assignRole($validated['role']);

        return back()->with('success', "Collaborateur {$user->name} créé avec le rôle {$validated['role']}.");
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->company_id === Auth::user()->company_id, 403);

        $validated = $request->validate([
            'name'      => 'required|string|max:191',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'fonction'  => 'nullable|string|max:100',
            'role'      => 'required|in:gerant,comptable,rh,marches',
            'password'  => 'nullable|string|min:6',
            'is_active' => 'boolean',
        ]);

        $data = [
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'fonction'  => $validated['fonction'],
            'is_active' => $request->boolean('is_active'),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        // Conserve le rôle super-admin s'il l'avait déjà
        $roles = $user->hasRole('super-admin') ? ['super-admin', $validated['role']] : [$validated['role']];
        $user->syncRoles($roles);

        return back()->with('success', "Profil de {$user->name} mis à jour.");
    }
}
