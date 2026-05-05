<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReviewRequest;
use App\Models\Article;
use App\Models\ArticleReviewerAssignment;
use App\Models\Notification;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Liste des articles assignés au reviewer
     */
    public function index(Request $request)
    {
        $assignments = ArticleReviewerAssignment::where('reviewer_id', $request->user()->id)
            ->with('article.auteur')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('reviewer.articles.index', compact('assignments'));
    }

    /**
     * Détail d'un article à évaluer
     */
    public function show(Request $request, Article $article)
    {
        // Vérifier que le reviewer est bien assigné à cet article
        $assignment = ArticleReviewerAssignment::where('article_id', $article->id)
            ->where('reviewer_id', $request->user()->id)
            ->firstOrFail();

        $article->load('auteur');

        // Vérifier si le reviewer a déjà soumis une review
        $existingReview = Review::where('article_id', $article->id)
            ->where('reviewer_id', $request->user()->id)
            ->first();

        return view('reviewer.articles.show', compact('article', 'assignment', 'existingReview'));
    }

    /**
     * Soumettre une évaluation
     */
    public function store(StoreReviewRequest $request, Article $article)
    {
        $user = $request->user();

        // Vérifier que le reviewer est assigné
        $assignment = ArticleReviewerAssignment::where('article_id', $article->id)
            ->where('reviewer_id', $user->id)
            ->firstOrFail();

        // Vérifier qu'il n'a pas déjà soumis une review
        $exists = Review::where('article_id', $article->id)
            ->where('reviewer_id', $user->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Vous avez déjà soumis une évaluation pour cet article.');
        }

        // Créer la review
        Review::create([
            'article_id'   => $article->id,
            'reviewer_id'  => $user->id,
            'proposition'  => $request->proposition,
            'observation'  => $request->observation,
            'submitted_at' => now(),
        ]);

        // Mettre à jour le statut de l'assignment
        $assignment->update(['status' => 'completed']);

        // Notification à l'éditeur en chef
        $chefs = User::where('role', 'editeur_chef')->pluck('id')->toArray();

        if (!empty($chefs)) {
            Notification::send(
                type: 'evaluation_terminee',
                message: "Le reviewer {$user->name} a terminé son évaluation de l'article \"{$article->titre}\".",
                recipientIds: $chefs,
                articleId: $article->id,
                actorUserId: $user->id
            );
        }

        return redirect()->route('reviewer.articles.index')
            ->with('success', 'Évaluation soumise avec succès !');
    }
}
