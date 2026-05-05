<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'id_version_precedente',
        'user_id_auteur',
        'titre',
        'description',
        'fichier_pdf',
        'status',
        'volume',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    // ─── Relations ────────────────────────────────────────

    /**
     * L'auteur de l'article
     */
    public function auteur()
    {
        return $this->belongsTo(User::class, 'user_id_auteur');
    }

    /**
     * Les reviews de cet article
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Les reviewers assignés via la table pivot
     */
    public function reviewers()
    {
        return $this->belongsToMany(User::class, 'article_reviewer_assignments', 'article_id', 'reviewer_id')
                    ->withPivot('status', 'assigned_by')
                    ->withTimestamps();
    }

    /**
     * Les assignments de reviewers
     */
    public function assignments()
    {
        return $this->hasMany(ArticleReviewerAssignment::class);
    }

    /**
     * La version précédente de cet article (relation réflexive)
     */
    public function versionPrecedente()
    {
        return $this->belongsTo(Article::class, 'id_version_precedente');
    }

    /**
     * Les versions suivantes (corrections) de cet article
     */
    public function versionsSuivantes()
    {
        return $this->hasMany(Article::class, 'id_version_precedente');
    }

    /**
     * Les notifications liées à cet article
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // ─── Helpers ──────────────────────────────────────────

    /**
     * Récupère l'historique complet des versions (toutes les versions précédentes)
     */
    public function getVersionHistory(): \Illuminate\Database\Eloquent\Collection
    {
        $versions = collect([$this]);
        $current = $this;

        while ($current->versionPrecedente) {
            $current = $current->versionPrecedente;
            $versions->push($current);
        }

        return new \Illuminate\Database\Eloquent\Collection($versions->reverse()->values());
    }

    /**
     * Récupère la dernière version de cet article
     */
    public function getLatestVersion(): self
    {
        $latest = $this;
        while ($latest->versionsSuivantes()->exists()) {
            $latest = $latest->versionsSuivantes()->latest()->first();
        }
        return $latest;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'soumis'              => 'Soumis',
            'en_evaluation'       => 'En Évaluation',
            'correction_requise'  => 'Correction Requise',
            'accepte'             => 'Accepté',
            'rejete'              => 'Rejeté',
            'publie'              => 'Publié',
            default               => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'soumis'              => 'bg-blue-100 text-blue-800',
            'en_evaluation'       => 'bg-yellow-100 text-yellow-800',
            'correction_requise'  => 'bg-orange-100 text-orange-800',
            'accepte'             => 'bg-green-100 text-green-800',
            'rejete'              => 'bg-red-100 text-red-800',
            'publie'              => 'bg-emerald-100 text-emerald-800',
            default               => 'bg-gray-100 text-gray-800',
        };
    }
}
