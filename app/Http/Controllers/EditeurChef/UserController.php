<?php

namespace App\Http\Controllers\EditeurChef;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * Liste des utilisateurs
     */
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('chef.users.index', compact('users'));
    }

    /**
     * Formulaire de création d'un éditeur ou reviewer
     */
    public function create()
    {
        return view('chef.users.create');
    }

    /**
     * Créer un nouvel éditeur ou reviewer
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'role'     => 'required|in:editeur,reviewer',
        ], [
            'username.required' => 'Le nom d\'utilisateur est obligatoire.',
            'username.unique'   => 'Ce nom d\'utilisateur est déjà pris.',
            'name.required'     => 'Le nom est obligatoire.',
            'email.required'    => 'L\'email est obligatoire.',
            'email.unique'      => 'Cet email est déjà utilisé.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'role.required'     => 'Le rôle est obligatoire.',
            'role.in'           => 'Le rôle doit être éditeur ou reviewer.',
        ]);

        User::create([
            'username' => $request->username,
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect()->route('chef.users.index')
            ->with('success', 'Utilisateur créé avec succès !');
    }

    /**
     * Supprimer un utilisateur
     */
    public function destroy(User $user)
    {
        if ($user->role === 'editeur_chef') {
            return back()->with('error', 'Impossible de supprimer un éditeur en chef.');
        }

        $user->delete();

        return back()->with('success', 'Utilisateur supprimé.');
    }
}
