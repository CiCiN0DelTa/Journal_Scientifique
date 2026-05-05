<?php

namespace App\Http\Controllers\Auteur;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\ResubmitArticleRequest;
use App\Models\Article;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    /**
     * Liste des articles de l'auteur connecté
     */
    public function index(Request $request)
    {
        $articles = Article::where('user_id_auteur', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('auteur.articles.index', compact('articles'));
    }

    /**
     * Formulaire de soumission d'un nouvel article
     */
    public function create()
    {
        return view('auteur.articles.create');
    }

    /**
     * Enregistrer un nouvel article soumis
     */
    public function store(StoreArticleRequest $request)
    {
        // Stocker le PDF
        $pdfPath = $request->file('fichier_pdf')->store('articles', 'public');

        // Créer l'article
        $article = Article::create([
            'user_id_auteur' => $request->user()->id,
            'titre'          => $request->titre,
            'description'    => $request->description,
            'fichier_pdf'    => $pdfPath,
            'status'         => 'soumis',
        ]);

        // Notification aux éditeurs et éditeur en chef
        $editeurs = User::whereIn('role', ['editeur', 'editeur_chef'])->pluck('id')->toArray();

        if (!empty($editeurs)) {
            Notification::send(
                type: 'soumission_article',
                message: "Nouvel article soumis : \"{$article->titre}\" par {$request->user()->name}",
                recipientIds: $editeurs,
                articleId: $article->id,
                actorUserId: $request->user()->id
            );
        }

        return redirect()->route('auteur.articles.index')
            ->with('success', 'Article soumis avec succès !');
    }

    /**
     * Détail d'un article de l'auteur
     */
    public function show(Request $request, Article $article)
    {
        if ($article->user_id_auteur !== $request->user()->id) {
            abort(403);
        }

        $article->load('reviews.reviewer', 'assignments.reviewer');

        return view('auteur.articles.show', compact('article'));
    }

    /**
     * Historique des versions d'un article
     */
    public function versions(Request $request, Article $article)
    {
        if ($article->user_id_auteur !== $request->user()->id) {
            abort(403);
        }

        $versions = $article->getVersionHistory();

        return view('auteur.articles.versions', compact('article', 'versions'));
    }

    /**
     * Formulaire de re-soumission d'une version corrigée
     */
    public function resubmitForm(Request $request, Article $article)
    {
        if ($article->user_id_auteur !== $request->user()->id) {
            abort(403);
        }

        if ($article->status !== 'correction_requise') {
            return back()->with('error', 'Cet article ne nécessite pas de correction.');
        }

        return view('auteur.articles.resubmit', compact('article'));
    }

    /**
     * Enregistrer la version corrigée
     */
    public function resubmit(ResubmitArticleRequest $request, Article $article)
    {
        if ($article->user_id_auteur !== $request->user()->id) {
            abort(403);
        }

        if ($article->status !== 'correction_requise') {
            return back()->with('error', 'Cet article ne nécessite pas de correction.');
        }

        // Stocker le nouveau PDF
        $pdfPath = $request->file('fichier_pdf')->store('articles', 'public');

        // Créer une nouvelle version liée à la précédente
        $newArticle = Article::create([
            'id_version_precedente' => $article->id,
            'user_id_auteur'        => $request->user()->id,
            'titre'                 => $request->titre,
            'description'           => $request->description,
            'fichier_pdf'           => $pdfPath,
            'status'                => 'soumis',
        ]);

        // Notification aux éditeurs
        $editeurs = User::whereIn('role', ['editeur', 'editeur_chef'])->pluck('id')->toArray();

        if (!empty($editeurs)) {
            Notification::send(
                type: 'soumission_article',
                message: "Version corrigée soumise : \"{$newArticle->titre}\" par {$request->user()->name}",
                recipientIds: $editeurs,
                articleId: $newArticle->id,
                actorUserId: $request->user()->id
            );
        }

        return redirect()->route('auteur.articles.index')
            ->with('success', 'Version corrigée soumise avec succès !');
    }
}
