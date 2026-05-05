<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ─── Rôle Helpers ─────────────────────────────────────
    public function isEditeurChef(): bool
    {
        return $this->role === 'editeur_chef';
    }

    public function isEditeur(): bool
    {
        return $this->role === 'editeur';
    }

    public function isReviewer(): bool
    {
        return $this->role === 'reviewer';
    }

    public function isAuteur(): bool
    {
        return $this->role === 'auteur';
    }

    public function isLecteur(): bool
    {
        return $this->role === 'lecteur';
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'editeur_chef' => 'Éditeur en Chef',
            'editeur'      => 'Éditeur',
            'reviewer'     => 'Reviewer',
            'auteur'       => 'Auteur',
            'lecteur'      => 'Lecteur',
            default        => $this->role,
        };
    }

    // ─── Relations ────────────────────────────────────────
    public function articles()
    {
        return $this->hasMany(Article::class, 'user_id_auteur');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    public function assignedArticles()
    {
        return $this->belongsToMany(Article::class, 'article_reviewer_assignments', 'reviewer_id', 'article_id')
                    ->withPivot('status', 'assigned_by')
                    ->withTimestamps();
    }

    public function notificationRecipients()
    {
        return $this->hasMany(NotificationRecipient::class);
    }

    public function unreadNotifications()
    {
        return $this->notificationRecipients()->where('is_read', false);
    }
}
