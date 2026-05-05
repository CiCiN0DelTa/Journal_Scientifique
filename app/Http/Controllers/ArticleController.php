<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    /**
     * Liste des articles publiés (public) avec recherche
     */
    public function index(Request $request)
    {
        $query = Article::where('status', 'publie')
            ->with('auteur')
            ->orderBy('published_at', 'desc');

        // Recherche par titre
        if ($request->filled('search')) {
            $query->where('titre', 'like', '%' . $request->search . '%');
        }

        // Filtre par volume
        if ($request->filled('volume')) {
            $query->where('volume', $request->volume);
        }

        $articles = $query->paginate(12);

        // Volumes distincts pour le filtre
        $volumes = Article::where('status', 'publie')
            ->whereNotNull('volume')
            ->distinct()
            ->pluck('volume')
            ->sort();

        return view('articles.index', compact('articles', 'volumes'));
    }

    /**
     * Détail d'un article publié
     */
    public function show(Article $article)
    {
        // Seuls les articles publiés sont visibles publiquement
        if ($article->status !== 'publie') {
            abort(404);
        }

        $article->load('auteur');

        return view('articles.show', compact('article'));
    }

    /**
     * Téléchargement du PDF (auth requise)
     */
    public function download(Article $article)
    {
        if ($article->status !== 'publie') {
            abort(404);
        }

        $path = $article->fichier_pdf;

        if (!Storage::disk('public')->exists($path)) {
            abort(404, 'Fichier non trouvé.');
        }

        return Storage::disk('public')->download($path, $article->titre . '.pdf');
    }
}
