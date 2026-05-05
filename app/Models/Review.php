<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'article_id',
        'reviewer_id',
        'proposition',
        'observation',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
        ];
    }

    // ─── Relations ────────────────────────────────────────

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    // ─── Helpers ──────────────────────────────────────────

    public function getPropositionLabelAttribute(): string
    {
        return match ($this->proposition) {
            'acceptation'                          => 'Acceptation',
            'acceptation_sous_reserve_correction'  => 'Acceptation sous réserve de correction',
            'rejet'                                => 'Rejet',
            default                                => $this->proposition,
        };
    }

    public function getPropositionColorAttribute(): string
    {
        return match ($this->proposition) {
            'acceptation'                          => 'bg-green-100 text-green-800',
            'acceptation_sous_reserve_correction'  => 'bg-orange-100 text-orange-800',
            'rejet'                                => 'bg-red-100 text-red-800',
            default                                => 'bg-gray-100 text-gray-800',
        };
    }
}
