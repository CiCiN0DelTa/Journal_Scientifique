<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleReviewerAssignment extends Model
{
    protected $fillable = [
        'article_id',
        'reviewer_id',
        'assigned_by',
        'status',
    ];

    // ─── Relations ────────────────────────────────────────

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function assignedByUser()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
