<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Redirige vers le bon dashboard selon le rôle
     */
    public function index(Request $request)
    {
        $user = $request->user();

        return match ($user->role) {
            'editeur_chef' => redirect()->route('chef.dashboard'),
            'editeur'      => redirect()->route('editeur.articles.index'),
            'reviewer'     => redirect()->route('reviewer.articles.index'),
            'auteur'       => redirect()->route('auteur.articles.index'),
            'lecteur'      => redirect()->route('articles.index'),
            default        => redirect()->route('home'),
        };
    }
}
