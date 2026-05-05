<?php

namespace App\Http\Controllers\Editeur;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssignReviewersRequest;
use App\Models\Article;
use App\Models\ArticleReviewerAssignment;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Liste des articles à gérer (soumis / en évaluation)
     */
    public function index()
    {
        $articles = Article::whereIn('status', ['soumis', 'en_evaluation'])
            ->with('auteur', 'assignments.reviewer')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('editeur.articles.index', compact('articles'));
    }

    /**
     * Détail d'un article avec ses reviews et assignments
     */
    public function show(Article $article)
    {
        $article->load('auteur', 'reviews.reviewer', 'assignments.reviewer');

        // Liste des reviewers disponibles pour affectation
        $reviewers = User::where('role', 'reviewer')->get();

        // Reviewers déjà assignés
        $assignedIds = $article->assignments->pluck('reviewer_id')->toArray();

        return view('editeur.articles.show', compact('article', 'reviewers', 'assignedIds'));
    }

    /**
     * Affecter des reviewers à un article
     */
    public function assignReviewers(AssignReviewersRequest $request, Article $article)
    {
        if (!in_array($article->status, ['soumis', 'en_evaluation'])) {
            return back()->with('error', 'Cet article ne peut plus recevoir de reviewers.');
        }

        $user = $request->user();

        foreach ($request->reviewers as $reviewerId) {
            // Éviter les doublons
            $exists = ArticleReviewerAssignment::where('article_id', $article->id)
                ->where('reviewer_id', $reviewerId)
                ->exists();

            if (!$exists) {
                ArticleReviewerAssignment::create([
                    'article_id'  => $article->id,
                    'reviewer_id' => $reviewerId,
                    'assigned_by' => $user->id,
                    'status'      => 'assigned',
                ]);
            }
        }

        // Mettre à jour le statut de l'article
        if ($article->status === 'soumis') {
            $article->update(['status' => 'en_evaluation']);
        }

        // Notification aux reviewers affectés
        Notification::send(
            type: 'affectation_reviewer',
            message: "Vous avez été assigné(e) à l'évaluation de l'article : \"{$article->titre}\"",
            recipientIds: $request->reviewers,
            articleId: $article->id,
            actorUserId: $user->id
        );

        // Notification à l'auteur
        Notification::send(
            type: 'affectation_reviewer',
            message: "Votre article \"{$article->titre}\" est maintenant en cours d'évaluation.",
            recipientIds: [$article->user_id_auteur],
            articleId: $article->id,
            actorUserId: $user->id
        );

        return back()->with('success', 'Reviewers affectés avec succès !');
    }
}
