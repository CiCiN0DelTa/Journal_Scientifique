<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auteur\ArticleController as AuteurArticleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EditeurChef\DashboardController as ChefDashboardController;
use App\Http\Controllers\EditeurChef\UserController as ChefUserController;
use App\Http\Controllers\Editeur\ArticleController as EditeurArticleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Reviewer\ReviewController;
use Illuminate\Support\Facades\Route;

// ─── Pages Publiques ──────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

// Téléchargement PDF (auth requise)
Route::get('/articles/{article}/download', [ArticleController::class, 'download'])
    ->middleware('auth')
    ->name('articles.download');

// ─── Dashboard (redirection selon rôle) ───────────────────
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// ─── Profil (Breeze) ──────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ─── Notifications ────────────────────────────────────────
Route::middleware('auth')->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/{notification}/read', [NotificationController::class, 'markAsRead'])->name('read');
    Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('readAll');
});

// ─── Espace Auteur ────────────────────────────────────────
Route::middleware(['auth', 'role:auteur'])
    ->prefix('auteur')
    ->name('auteur.')
    ->group(function () {
        Route::get('/articles', [AuteurArticleController::class, 'index'])->name('articles.index');
        Route::get('/articles/create', [AuteurArticleController::class, 'create'])->name('articles.create');
        Route::post('/articles', [AuteurArticleController::class, 'store'])->name('articles.store');
        Route::get('/articles/{article}', [AuteurArticleController::class, 'show'])->name('articles.show');
        Route::get('/articles/{article}/versions', [AuteurArticleController::class, 'versions'])->name('articles.versions');
        Route::get('/articles/{article}/resubmit', [AuteurArticleController::class, 'resubmitForm'])->name('articles.resubmit');
        Route::post('/articles/{article}/resubmit', [AuteurArticleController::class, 'resubmit'])->name('articles.resubmit.store');
    });

// ─── Espace Éditeur ──────────────────────────────────────
Route::middleware(['auth', 'role:editeur,editeur_chef'])
    ->prefix('editeur')
    ->name('editeur.')
    ->group(function () {
        Route::get('/articles', [EditeurArticleController::class, 'index'])->name('articles.index');
        Route::get('/articles/{article}', [EditeurArticleController::class, 'show'])->name('articles.show');
        Route::post('/articles/{article}/assign', [EditeurArticleController::class, 'assignReviewers'])->name('articles.assign');
    });

// ─── Espace Reviewer ─────────────────────────────────────
Route::middleware(['auth', 'role:reviewer'])
    ->prefix('reviewer')
    ->name('reviewer.')
    ->group(function () {
        Route::get('/articles', [ReviewController::class, 'index'])->name('articles.index');
        Route::get('/articles/{article}', [ReviewController::class, 'show'])->name('articles.show');
        Route::post('/articles/{article}/review', [ReviewController::class, 'store'])->name('articles.review');
    });

// ─── Espace Éditeur en Chef ──────────────────────────────
Route::middleware(['auth', 'role:editeur_chef'])
    ->prefix('chef')
    ->name('chef.')
    ->group(function () {
        Route::get('/dashboard', [ChefDashboardController::class, 'index'])->name('dashboard');
        Route::get('/articles', [ChefDashboardController::class, 'articles'])->name('articles.index');
        Route::get('/articles/{article}', [ChefDashboardController::class, 'showArticle'])->name('articles.show');
        Route::post('/articles/{article}/decision', [ChefDashboardController::class, 'decision'])->name('articles.decision');
        Route::post('/articles/{article}/publish', [ChefDashboardController::class, 'publish'])->name('articles.publish');

        Route::get('/users', [ChefUserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [ChefUserController::class, 'create'])->name('users.create');
        Route::post('/users', [ChefUserController::class, 'store'])->name('users.store');
        Route::delete('/users/{user}', [ChefUserController::class, 'destroy'])->name('users.destroy');
    });

require __DIR__.'/auth.php';
