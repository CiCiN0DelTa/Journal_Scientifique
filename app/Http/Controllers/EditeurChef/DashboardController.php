<?php

namespace App\Http\Controllers\EditeurChef;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Notification;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Vue globale du système pour l'éditeur en chef
     */
    public function index()
    {
        $stats = [
            'total_articles'   => Article::count(),
            'soumis'           => Article::where('status', 'soumis')->count(),
            'en_evaluation'    => Article::where('status', 'en_evaluation')->count(),
            'acceptes'         => Article::where('status', 'accepte')->count(),
            'publies'          => Article::where('status', 'publie')->count(),
            'rejetes'          => Article::where('status', 'rejete')->count(),
            'corrections'      => Article::where('status', 'correction_requise')->count(),
            'total_users'      => User::count(),
            'total_reviewers'  => User::where('role', 'reviewer')->count(),
            'total_reviews'    => Review::count(),
        ];

        $articlesRecents = Article::with('auteur')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('chef.dashboard', compact('stats', 'articlesRecents'));
    }

    /**
     * Liste de tous les articles
     */
    public function articles(Request $request)
    {
        $query = Article::with('auteur', 'reviews', 'assignments');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $articles = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('chef.articles.index', compact('articles'));
    }

    /**
     * Détail d'un article avec toutes les reviews
     */
    public function showArticle(Article $article)
    {
        $article->load('auteur', 'reviews.reviewer', 'assignments.reviewer');

        return view('chef.articles.show', compact('article'));
    }

    /**
     * Prendre la décision finale sur un article
     */
    public function decision(Request $request, Article $article)
    {
        $request->validate([
            'decision' => 'required|in:accepte,rejete,correction_requise',
            'commentaire' => 'nullable|string',
        ]);

        // Vérifier qu'il y a au moins des reviews
        if ($article->reviews->isEmpty()) {
            return back()->with('error', 'Aucune évaluation disponible pour prendre une décision.');
        }

        $decision = $request->decision;
        $article->update(['status' => $decision]);

        // Notification à l'auteur
        $messageAuteur = match ($decision) {
            'accepte'             => "Votre article \"{$article->titre}\" a été accepté ! Il sera bientôt publié.",
            'rejete'              => "Votre article \"{$article->titre}\" a été rejeté.",
            'correction_requise'  => "Des corrections sont demandées pour votre article \"{$article->titre}\". Veuillez soumettre une version corrigée.",
        };

        $notifType = match ($decision) {
            'accepte'             => 'decision_finale',
            'rejete'              => 'decision_finale',
            'correction_requise'  => 'correction_demandee',
        };

        Notification::send(
            type: $notifType,
            message: $messageAuteur,
            recipientIds: [$article->user_id_auteur],
            articleId: $article->id,
            actorUserId: $request->user()->id,
            payload: $request->commentaire ? ['commentaire' => $request->commentaire] : null
        );

        $successMsg = match ($decision) {
            'accepte'             => 'Article accepté.',
            'rejete'              => 'Article rejeté.',
            'correction_requise'  => 'Correction demandée à l\'auteur.',
        };

        return back()->with('success', $successMsg);
    }

    /**
     * Publier un article accepté
     */
    public function publish(Request $request, Article $article)
    {
        if ($article->status !== 'accepte') {
            return back()->with('error', 'Seul un article accepté peut être publié.');
        }

        $request->validate([
            'volume' => 'nullable|string|max:50',
        ]);

        $article->update([
            'status'       => 'publie',
            'volume'       => $request->volume,
            'published_at' => now(),
        ]);

        // Notification à l'auteur
        Notification::send(
            type: 'publication_article',
            message: "Votre article \"{$article->titre}\" a été publié !",
            recipientIds: [$article->user_id_auteur],
            articleId: $article->id,
            actorUserId: $request->user()->id
        );

        return back()->with('success', 'Article publié avec succès !');
    }
}
