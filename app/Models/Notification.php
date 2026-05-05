<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'type',
        'article_id',
        'actor_user_id',
        'message',
        'payload',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }

    // ─── Relations ────────────────────────────────────────

    public function recipients()
    {
        return $this->hasMany(NotificationRecipient::class);
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }

    // ─── Factory Method ──────────────────────────────────

    /**
     * Crée une notification et l'envoie à plusieurs destinataires
     */
    public static function send(
        string $type,
        string $message,
        array $recipientIds,
        ?int $articleId = null,
        ?int $actorUserId = null,
        ?array $payload = null
    ): self {
        $notification = self::create([
            'type'          => $type,
            'article_id'    => $articleId,
            'actor_user_id' => $actorUserId,
            'message'       => $message,
            'payload'       => $payload,
        ]);

        foreach ($recipientIds as $userId) {
            $notification->recipients()->create([
                'user_id' => $userId,
            ]);
        }

        return $notification;
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'soumission_article'    => 'Nouvelle soumission',
            'affectation_reviewer'  => 'Affectation reviewer',
            'evaluation_terminee'   => 'Évaluation terminée',
            'decision_finale'       => 'Décision finale',
            'correction_demandee'   => 'Correction demandée',
            'publication_article'   => 'Article publié',
            default                 => $this->type,
        };
    }

    public function getTypeIconAttribute(): string
    {
        return match ($this->type) {
            'soumission_article'    => '📄',
            'affectation_reviewer'  => '👥',
            'evaluation_terminee'   => '✅',
            'decision_finale'       => '⚖️',
            'correction_demandee'   => '✏️',
            'publication_article'   => '📢',
            default                 => '🔔',
        };
    }
}
