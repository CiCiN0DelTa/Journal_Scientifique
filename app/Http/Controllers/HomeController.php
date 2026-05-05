<?php

namespace App\Http\Controllers;

use App\Models\Article;

class HomeController extends Controller
{
    /**
     * Page d'accueil publique
     */
    public function index()
    {
        $articlesRecents = Article::where('status', 'publie')
            ->orderBy('published_at', 'desc')
            ->limit(6)
            ->get();

        $totalPublies = Article::where('status', 'publie')->count();

        return view('home', compact('articlesRecents', 'totalPublies'));
    }
}
