# 📚 Journal Scientifique — Documentation Complète

## Table des Matières

1. [Présentation du Projet](#1-présentation-du-projet)
2. [Prérequis & Installation](#2-prérequis--installation)
3. [Lancement du Projet](#3-lancement-du-projet)
4. [Architecture du Projet](#4-architecture-du-projet)
5. [Base de Données](#5-base-de-données)
6. [Modèles Eloquent & Relations](#6-modèles-eloquent--relations)
7. [Authentification & Rôles](#7-authentification--rôles)
8. [Middleware & Contrôle d'Accès](#8-middleware--contrôle-daccès)
9. [Routes & Contrôleurs](#9-routes--contrôleurs)
10. [Workflow Métier](#10-workflow-métier)
11. [Système de Notifications](#11-système-de-notifications)
12. [Vues Blade & Interface](#12-vues-blade--interface)
13. [Validation des Données](#13-validation-des-données)
14. [Seeders & Données de Test](#14-seeders--données-de-test)
15. [Fonctionnalités Laravel Utilisées](#15-fonctionnalités-laravel-utilisées)
16. [Comptes de Test](#16-comptes-de-test)

---

## 1. Présentation du Projet

**Journal Scientifique** est une application web développée avec **Laravel 13** dans le cadre du TP de Développement Web (M1 S2). Elle gère le **cycle de vie complet des articles scientifiques** :

```
Soumission → Affectation Reviewers → Évaluation → Décision → Publication
```

### Objectifs pédagogiques démontrés
- Maîtrise du framework Laravel (MVC)
- Modélisation de données complexes avec Eloquent ORM
- Authentification et contrôle d'accès par rôles
- Gestion de fichiers (upload PDF)
- Système de notifications interne
- Validation serveur complète
- Interface responsive avec Blade + Tailwind CSS

---

## 2. Prérequis & Installation

### Prérequis
| Outil | Version |
|-------|---------|
| PHP | ≥ 8.3 |
| Composer | ≥ 2.x |
| Node.js | ≥ 18.x |
| npm | ≥ 9.x |
| MySQL | ≥ 8.x (via WAMP) |
| WAMP Server | Installé et démarré |

### Installation pas à pas

```bash
# 1. Se placer dans le dossier du projet
cd Journal_scientifique

# 2. Installer les dépendances PHP
composer install

# 3. Installer les dépendances JavaScript
npm install

# 4. Copier le fichier d'environnement (si nécessaire)
copy .env.example .env

# 5. Générer la clé de l'application
php artisan key:generate
```

### Configuration de la base de données

Dans le fichier `.env`, la configuration MySQL pour WAMP est :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=journal_scientifique
DB_USERNAME=root
DB_PASSWORD=
```

> **Important** : Il faut d'abord créer la base de données `journal_scientifique` dans phpMyAdmin
> (accessible via http://localhost/phpmyadmin) ou via la commande MySQL :
> ```sql
> CREATE DATABASE journal_scientifique CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
> ```

---

## 3. Lancement du Projet

```bash
# 1. Lancer les migrations (crée toutes les tables)
php artisan migrate:fresh

# 2. Remplir la base avec les données de test
php artisan migrate:fresh --seed

# 3. Créer le lien symbolique pour le stockage des fichiers PDF
php artisan storage:link

# 4. Compiler les assets front-end (CSS/JS)
npm run build

# 5. Lancer le serveur de développement
php artisan serve
```

L'application est accessible sur : **http://127.0.0.1:8000**

> Pour le mode développement avec rechargement automatique :
> ```bash
> # Terminal 1 : Serveur Laravel
> php artisan serve
>
> # Terminal 2 : Vite (hot reload CSS/JS)
> npm run dev
> ```

---

## 4. Architecture du Projet

```
Journal_scientifique/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/                          # Contrôleurs Breeze (login, register)
│   │   │   │   ├── AuthenticatedSessionController.php
│   │   │   │   ├── RegisteredUserController.php
│   │   │   │   └── ...
│   │   │   ├── Auteur/
│   │   │   │   └── ArticleController.php      # Soumission & suivi auteur
│   │   │   ├── Editeur/
│   │   │   │   └── ArticleController.php      # Gestion & affectation reviewers
│   │   │   ├── EditeurChef/
│   │   │   │   ├── DashboardController.php    # Dashboard, décision, publication
│   │   │   │   └── UserController.php         # Gestion des comptes
│   │   │   ├── Reviewer/
│   │   │   │   └── ReviewController.php       # Évaluation des articles
│   │   │   ├── ArticleController.php          # Pages publiques articles
│   │   │   ├── DashboardController.php        # Redirection par rôle
│   │   │   ├── HomeController.php             # Page d'accueil
│   │   │   └── NotificationController.php     # Gestion notifications
│   │   ├── Middleware/
│   │   │   └── CheckRole.php                  # Middleware de vérification de rôle
│   │   └── Requests/
│   │       ├── AssignReviewersRequest.php      # Validation affectation
│   │       ├── ResubmitArticleRequest.php      # Validation re-soumission
│   │       ├── StoreArticleRequest.php         # Validation soumission
│   │       └── StoreReviewRequest.php          # Validation évaluation
│   ├── Models/
│   │   ├── Article.php                        # Modèle Article
│   │   ├── ArticleReviewerAssignment.php      # Modèle Assignation
│   │   ├── Notification.php                   # Modèle Notification
│   │   ├── NotificationRecipient.php          # Modèle Destinataire
│   │   ├── Review.php                         # Modèle Évaluation
│   │   └── User.php                           # Modèle Utilisateur
│   └── Providers/
│       └── AppServiceProvider.php             # Configuration MySQL
├── bootstrap/
│   └── app.php                                # Enregistrement middleware
├── database/
│   ├── migrations/                            # 7 fichiers de migration
│   ├── seeders/
│   │   └── DatabaseSeeder.php                 # Données de test
│   └── schema.sql                             # Schéma SQL commenté
├── resources/
│   ├── css/app.css                            # Styles Tailwind
│   ├── js/
│   │   ├── app.js                             # Point d'entrée JS (Alpine.js)
│   │   └── bootstrap.js                       # Configuration Axios
│   └── views/
│       ├── layouts/                           # Layouts Blade
│       │   ├── app.blade.php                  # Layout principal
│       │   ├── guest.blade.php                # Layout visiteur
│       │   └── navigation.blade.php           # Barre de navigation
│       ├── auth/                              # Pages d'authentification
│       ├── articles/                          # Pages publiques articles
│       ├── auteur/articles/                   # Dashboard auteur
│       ├── editeur/articles/                  # Dashboard éditeur
│       ├── reviewer/articles/                 # Dashboard reviewer
│       ├── chef/                              # Dashboard éditeur en chef
│       │   ├── articles/
│       │   ├── users/
│       │   └── dashboard.blade.php
│       ├── notifications/                     # Page notifications
│       └── home.blade.php                     # Page d'accueil
├── routes/
│   ├── web.php                                # Toutes les routes web
│   └── auth.php                               # Routes authentification (Breeze)
├── .env                                       # Configuration environnement
├── composer.json                              # Dépendances PHP
└── package.json                               # Dépendances JS
```

### Pattern MVC utilisé

```
Requête HTTP → Routes (web.php) → Middleware → Controller → Model → View (Blade)
                                    ↓
                              Form Request
                            (validation)
```

---

## 5. Base de Données

### Diagramme des tables

```
┌─────────────────────┐     ┌──────────────────────────────────┐
│       users          │     │           articles                │
├─────────────────────┤     ├──────────────────────────────────┤
│ id (PK)             │     │ id (PK)                          │
│ username (UNIQUE)   │◄────│ user_id_auteur (FK)              │
│ name                │     │ id_version_precedente (FK self)  │──┐
│ email (UNIQUE)      │     │ titre                            │  │
│ password            │     │ description                      │  │
│ role (ENUM)         │     │ fichier_pdf                      │  │
│ timestamps          │     │ status (ENUM)                    │  │
└─────┬───────────────┘     │ volume                           │  │
      │                     │ published_at                     │  │
      │                     │ timestamps                       │  │
      │                     └──────┬───────────────────────────┘  │
      │                            │           ▲                   │
      │                            │           └───────────────────┘
      │                            │              Relation réflexive
      │     ┌──────────────────────┴─────────────────────┐
      │     │    article_reviewer_assignments             │
      │     ├────────────────────────────────────────────┤
      ├────►│ reviewer_id (FK → users)                   │
      ├────►│ assigned_by (FK → users)                   │
      │     │ article_id  (FK → articles)                │
      │     │ status (ENUM: assigned/in_progress/done)   │
      │     └────────────────────────────────────────────┘
      │
      │     ┌────────────────────────────────────────────┐
      │     │              reviews                        │
      │     ├────────────────────────────────────────────┤
      ├────►│ reviewer_id (FK → users)                   │
      │     │ article_id  (FK → articles)                │
      │     │ proposition (ENUM)                         │
      │     │ observation (TEXT)                          │
      │     │ submitted_at                               │
      │     │ UNIQUE(article_id, reviewer_id)            │
      │     └────────────────────────────────────────────┘
      │
      │     ┌────────────────────────────────────────────┐
      │     │           notifications                     │
      │     ├────────────────────────────────────────────┤
      ├────►│ actor_user_id (FK → users)                 │
      │     │ article_id (FK → articles)                 │
      │     │ type (ENUM)                                │
      │     │ message (TEXT)                              │
      │     │ payload (JSON)                              │
      │     └──────────┬─────────────────────────────────┘
      │                │
      │     ┌──────────┴─────────────────────────────────┐
      │     │       notification_recipients               │
      │     ├────────────────────────────────────────────┤
      ├────►│ user_id (FK → users)                       │
      │     │ notification_id (FK → notifications)       │
      │     │ is_read (BOOLEAN)                          │
      │     │ read_at                                    │
      │     └────────────────────────────────────────────┘
```

### Les ENUMs utilisés

**Rôles utilisateurs** (`users.role`) :
| Valeur | Description |
|--------|-------------|
| `editeur_chef` | Admin global du journal |
| `editeur` | Gère les soumissions, affecte les reviewers |
| `reviewer` | Évalue les articles assignés |
| `auteur` | Soumet et suit ses articles |
| `lecteur` | Consulte les articles publiés |

**Statut des articles** (`articles.status`) :
| Valeur | Description |
|--------|-------------|
| `soumis` | Article vient d'être soumis par l'auteur |
| `en_evaluation` | Des reviewers ont été assignés |
| `correction_requise` | L'éditeur en chef demande des corrections |
| `accepte` | Article accepté, prêt pour publication |
| `rejete` | Article définitivement rejeté |
| `publie` | Article publié et visible publiquement |

**Propositions des reviewers** (`reviews.proposition`) :
| Valeur | Description |
|--------|-------------|
| `acceptation` | L'article est prêt à être publié |
| `acceptation_sous_reserve_correction` | Accepté avec corrections mineures |
| `rejet` | L'article ne remplit pas les critères |

> **Fichier SQL** : Le schéma complet avec commentaires détaillés est disponible dans `database/schema.sql`.

---

## 6. Modèles Eloquent & Relations

### Vue d'ensemble des relations

```php
// User (1) ──── (N) Article        → Un auteur a plusieurs articles
// User (N) ──── (N) Article        → Via article_reviewer_assignments (pivot)
// Article (1) ──── (N) Review      → Un article a plusieurs évaluations
// Article (1) ──── (1) Article     → Relation réflexive (versions)
// Notification (1) ──── (N) NotificationRecipient
```

### Modèle User (`app/Models/User.php`)

```php
class User extends Authenticatable
{
    // Champs remplissables
    protected $fillable = ['username', 'name', 'email', 'password', 'role'];

    // ── Helpers de rôle ──
    // Permettent de vérifier le rôle facilement dans les vues et contrôleurs
    public function isEditeurChef(): bool { return $this->role === 'editeur_chef'; }
    public function isEditeur(): bool     { return $this->role === 'editeur'; }
    public function isReviewer(): bool    { return $this->role === 'reviewer'; }
    public function isAuteur(): bool      { return $this->role === 'auteur'; }
    public function isLecteur(): bool     { return $this->role === 'lecteur'; }

    // Vérifie si l'utilisateur a un des rôles passés en paramètre
    public function hasRole(string ...$roles): bool {
        return in_array($this->role, $roles);
    }

    // ── Relations Eloquent ──
    public function articles()         // hasMany → ses articles soumis
    public function reviews()          // hasMany → ses évaluations
    public function assignedArticles() // belongsToMany via pivot → articles à évaluer
    public function unreadNotifications() // hasMany filtré → notifications non lues

    // ── Accessor ──
    // Utilisé dans les vues : $user->role_label → "Éditeur en Chef"
    public function getRoleLabelAttribute(): string
}
```

**Fonctionnalités Laravel utilisées :**
- `HasFactory` — pour les factories/seeders
- `Notifiable` — trait Laravel pour les notifications
- `protected $fillable` — protection contre l'assignation de masse
- `casts()` — conversion automatique des types (password → hashed)
- **Accessors** (`getRoleLabelAttribute`) — propriétés calculées dynamiques

### Modèle Article (`app/Models/Article.php`)

```php
class Article extends Model
{
    // ── Relations ──
    public function auteur()             // belongsTo(User) → l'auteur
    public function reviews()            // hasMany(Review) → les évaluations
    public function reviewers()          // belongsToMany via pivot → reviewers assignés
    public function assignments()        // hasMany(Assignment)
    public function versionPrecedente()  // belongsTo(Article, 'id_version_precedente')
    public function versionsSuivantes()  // hasMany(Article, 'id_version_precedente')

    // ── Méthodes métier ──
    // Remonte toute la chaîne de versions précédentes
    public function getVersionHistory(): Collection

    // ── Accessors pour l'affichage ──
    public function getStatusLabelAttribute(): string  // "En Évaluation"
    public function getStatusColorAttribute(): string  // "bg-yellow-100 text-yellow-800"
}
```

**Point clé : Relation réflexive**
La colonne `id_version_precedente` pointe vers `articles.id` (même table). Cela permet de chaîner les versions :

```
Article v1 (soumis) ← Article v2 (correction) ← Article v3 (correction)
```

La méthode `getVersionHistory()` parcourt cette chaîne pour afficher l'historique complet.

### Modèle Notification (`app/Models/Notification.php`)

```php
class Notification extends Model
{
    // ── Factory Method (Design Pattern) ──
    // Crée une notification + ses destinataires en une seule opération
    public static function send(
        string $type,      // Type de notification
        string $message,   // Message affiché
        array $recipientIds, // Liste des IDs destinataires
        ?int $articleId,   // Article concerné
        ?int $actorUserId, // Qui a déclenché l'action
        ?array $payload    // Données supplémentaires en JSON
    ): self
}
```

**Pourquoi cette structure ?**
- Une notification peut avoir **plusieurs destinataires** (table `notification_recipients`)
- On peut suivre **qui a lu quoi** individuellement (`is_read`, `read_at`)
- Le champ `payload` (JSON) permet de stocker des données contextuelles sans modifier le schéma

---

## 7. Authentification & Rôles

### Laravel Breeze

L'authentification est gérée par **Laravel Breeze** (stack Blade), qui fournit :
- Page de connexion (`/login`)
- Page d'inscription (`/register`)
- Gestion du profil (`/profile`)
- Déconnexion
- Réinitialisation de mot de passe

**Installation effectuée :**
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
```

### Modification de l'inscription

Le contrôleur d'inscription a été modifié pour ajouter :
- Le champ `username` (obligatoire, unique)
- Le choix du `role` (limité à **auteur** ou **lecteur** pour l'inscription publique)

```php
// app/Http/Controllers/Auth/RegisteredUserController.php
$request->validate([
    'username' => ['required', 'string', 'max:255', 'unique:users'],
    'name'     => ['required', 'string', 'max:255'],
    'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
    'password' => ['required', 'confirmed', Rules\Password::defaults()],
    'role'     => ['required', 'in:auteur,lecteur'],  // Limité !
]);
```

> **Règle métier** : Les comptes `editeur` et `reviewer` sont créés uniquement par l'éditeur en chef via `/chef/users/create`.

---

## 8. Middleware & Contrôle d'Accès

### Middleware CheckRole

```php
// app/Http/Middleware/CheckRole.php
class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user() || !in_array($request->user()->role, $roles)) {
            abort(403, 'Accès non autorisé.');
        }
        return $next($request);
    }
}
```

**Enregistrement dans `bootstrap/app.php`** :
```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'role' => CheckRole::class,
    ]);
})
```

**Utilisation dans les routes** :
```php
// Un seul rôle
Route::middleware(['auth', 'role:auteur'])->group(...)

// Plusieurs rôles acceptés
Route::middleware(['auth', 'role:editeur,editeur_chef'])->group(...)
```

### Résumé des accès par rôle

| Page / Action | Visiteur | Lecteur | Auteur | Éditeur | Reviewer | Chef |
|---------------|:--------:|:-------:|:------:|:-------:|:--------:|:----:|
| Page d'accueil | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| Liste articles publiés | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| Télécharger PDF | ❌ | ✅ | ✅ | ✅ | ✅ | ✅ |
| Soumettre un article | ❌ | ❌ | ✅ | ❌ | ❌ | ❌ |
| Affecter des reviewers | ❌ | ❌ | ❌ | ✅ | ❌ | ✅ |
| Déposer une évaluation | ❌ | ❌ | ❌ | ❌ | ✅ | ❌ |
| Décision finale | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ |
| Publier un article | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ |
| Gérer les utilisateurs | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ |

---

## 9. Routes & Contrôleurs

### Organisation des routes (`routes/web.php`)

Les routes sont organisées par **groupes de middleware** avec des préfixes et des noms :

```php
// ── ROUTES PUBLIQUES (pas d'auth) ──
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

// ── TÉLÉCHARGEMENT PDF (auth requise) ──
Route::get('/articles/{article}/download', ...)->middleware('auth');

// ── REDIRECTION DASHBOARD PAR RÔLE ──
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth');

// ── ESPACE AUTEUR (middleware: auth + role:auteur) ──
Route::middleware(['auth', 'role:auteur'])->prefix('auteur')->name('auteur.')->group(...)

// ── ESPACE ÉDITEUR (middleware: auth + role:editeur,editeur_chef) ──
Route::middleware(['auth', 'role:editeur,editeur_chef'])->prefix('editeur')->name('editeur.')->group(...)

// ── ESPACE REVIEWER (middleware: auth + role:reviewer) ──
Route::middleware(['auth', 'role:reviewer'])->prefix('reviewer')->name('reviewer.')->group(...)

// ── ESPACE ÉDITEUR EN CHEF (middleware: auth + role:editeur_chef) ──
Route::middleware(['auth', 'role:editeur_chef'])->prefix('chef')->name('chef.')->group(...)
```

**Fonctionnalités Laravel utilisées :**
- `prefix()` — préfixe d'URL pour grouper les routes
- `name()` — nommage des routes pour `route('auteur.articles.index')`
- `middleware()` — application de middleware au groupe
- `Route::get/post()` — méthodes HTTP
- **Route Model Binding** — `Article $article` dans les paramètres du contrôleur

### Contrôleurs détaillés

#### DashboardController — Redirection par rôle
```php
public function index(Request $request)
{
    return match ($request->user()->role) {
        'editeur_chef' => redirect()->route('chef.dashboard'),
        'editeur'      => redirect()->route('editeur.articles.index'),
        'reviewer'     => redirect()->route('reviewer.articles.index'),
        'auteur'       => redirect()->route('auteur.articles.index'),
        'lecteur'      => redirect()->route('articles.index'),
    };
}
```
Utilise `match` (PHP 8.0+) pour une redirection propre.

#### Auteur\ArticleController — Soumission d'article
```php
public function store(StoreArticleRequest $request)
{
    // 1. Upload du PDF dans storage/app/public/articles/
    $pdfPath = $request->file('fichier_pdf')->store('articles', 'public');

    // 2. Création de l'article avec le statut initial 'soumis'
    $article = Article::create([...]);

    // 3. Notification aux éditeurs
    $editeurs = User::whereIn('role', ['editeur', 'editeur_chef'])->pluck('id')->toArray();
    Notification::send(...);
}
```

#### EditeurChef\DashboardController — Décision finale
```php
public function decision(Request $request, Article $article)
{
    // Vérifie qu'il y a au moins des reviews
    // Met à jour le statut selon la décision (accepte, rejete, correction_requise)
    // Envoie une notification à l'auteur avec le résultat
}
```

---

## 10. Workflow Métier

### Diagramme du workflow complet

```
                    ┌───────────────┐
                    │   AUTEUR      │
                    │ soumet article│
                    └───────┬───────┘
                            │
                            ▼
                    ┌───────────────┐     Notification →
                    │    SOUMIS     │     éditeur + chef
                    └───────┬───────┘
                            │
                    ┌───────┴───────┐
                    │   ÉDITEUR     │
                    │ affecte ≥3    │
                    │  reviewers    │
                    └───────┬───────┘
                            │
                            ▼
                    ┌───────────────┐     Notification →
                    │ EN_EVALUATION │     reviewers + auteur
                    └───────┬───────┘
                            │
                    ┌───────┴───────┐
                    │  REVIEWERS    │
                    │  évaluent     │
                    │ (1 avis chacun)│
                    └───────┬───────┘
                            │              Notification →
                            │              chef (à chaque éval)
                            ▼
                    ┌───────────────┐
                    │ ÉDITEUR CHEF  │
                    │ décision finale│
                    └───┬───┬───┬───┘
                        │   │   │
           ┌────────────┘   │   └────────────┐
           ▼                ▼                ▼
    ┌──────────┐    ┌──────────────┐  ┌──────────┐
    │ ACCEPTÉ  │    │  CORRECTION  │  │  REJETÉ  │
    └────┬─────┘    │   REQUISE    │  └──────────┘
         │          └──────┬───────┘       Notification →
         │                 │               auteur
         │                 ▼
         │          ┌──────────────┐
         │          │   AUTEUR     │
         │          │ re-soumet    │
         │          │ (new version)│
         │          └──────┬───────┘
         │                 │
         │                 └──→ Retour à SOUMIS
         ▼
    ┌──────────┐
    │  PUBLIÉ  │     Notification → auteur
    │ (visible │
    │ publique)│
    └──────────┘
```

### Transitions de statut

| Depuis | Vers | Déclenché par | Action |
|--------|------|--------------|--------|
| — | `soumis` | Auteur | Soumet un article |
| `soumis` | `en_evaluation` | Éditeur | Affecte ≥ 3 reviewers |
| `en_evaluation` | `accepte` | Éditeur en Chef | Décision finale |
| `en_evaluation` | `rejete` | Éditeur en Chef | Décision finale |
| `en_evaluation` | `correction_requise` | Éditeur en Chef | Décision finale |
| `correction_requise` | `soumis` (new) | Auteur | Re-soumet une version corrigée |
| `accepte` | `publie` | Éditeur en Chef | Publie l'article |

### Gestion des versions

Quand un auteur re-soumet une version corrigée :
1. Un **nouvel enregistrement** `Article` est créé
2. La colonne `id_version_precedente` pointe vers l'ancien article
3. Le nouvel article reprend le statut `soumis`
4. L'ancien article garde son statut `correction_requise`

Cela forme une **chaîne liée** consultable via l'historique des versions.

---

## 11. Système de Notifications

### Architecture

```
┌──────────────────┐          ┌──────────────────────┐
│   notifications  │ 1 ──── N │ notification_recipients│
├──────────────────┤          ├──────────────────────┤
│ type             │          │ user_id              │
│ article_id       │          │ is_read              │
│ actor_user_id    │          │ read_at              │
│ message          │          │                      │
│ payload (JSON)   │          │                      │
└──────────────────┘          └──────────────────────┘
```

**Pourquoi 2 tables ?**
Une seule action (ex: soumission d'article) peut notifier **plusieurs personnes** (tous les éditeurs). Au lieu de dupliquer la notification, on a une seule entrée dans `notifications` et N entrées dans `notification_recipients`.

### Événements qui déclenchent des notifications

| Événement | Type | Destinataires |
|-----------|------|--------------|
| Soumission d'article | `soumission_article` | Éditeurs + Chef |
| Affectation reviewers | `affectation_reviewer` | Reviewers assignés + Auteur |
| Évaluation terminée | `evaluation_terminee` | Chef |
| Décision accepter/rejeter | `decision_finale` | Auteur |
| Correction demandée | `correction_demandee` | Auteur |
| Publication | `publication_article` | Auteur |

### Utilisation dans le code

```php
// Envoi d'une notification à plusieurs destinataires
Notification::send(
    type: 'soumission_article',
    message: "Nouvel article soumis : \"{$article->titre}\" par {$user->name}",
    recipientIds: [$chef->id, $editeur1->id, $editeur2->id],
    articleId: $article->id,
    actorUserId: $user->id
);
```

### Badge de notification dans la navbar

```php
// Dans navigation.blade.php
@if(auth()->user()->unreadNotifications()->count() > 0)
    <span class="badge">{{ auth()->user()->unreadNotifications()->count() }}</span>
@endif
```

---

## 12. Vues Blade & Interface

### Système de templates Blade

```
layouts/app.blade.php          ← Layout principal (navbar + footer)
    └── @yield / {{ $slot }}   ← Contenu de la page enfant
        ├── home.blade.php
        ├── articles/index.blade.php
        ├── auteur/articles/index.blade.php
        └── ...
```

**Composants Blade Breeze utilisés :**
- `<x-app-layout>` — layout authentifié
- `<x-guest-layout>` — layout visiteur (login/register)
- `<x-nav-link>` — lien de navigation actif/inactif
- `<x-input-label>` — label de formulaire
- `<x-text-input>` — champ de saisie
- `<x-input-error>` — affichage des erreurs de validation
- `<x-primary-button>` — bouton principal
- `<x-dropdown>` — menu déroulant

### Navigation dynamique par rôle

La barre de navigation affiche des liens différents selon le rôle :

```blade
@if(auth()->user()->isAuteur())
    <x-nav-link :href="route('auteur.articles.index')">Mes Articles</x-nav-link>
@endif

@if(auth()->user()->isEditeurChef())
    <x-nav-link :href="route('chef.dashboard')">Administration</x-nav-link>
@endif
```

### Flash Messages

Les messages de succès/erreur sont affichés automatiquement :

```blade
{{-- Dans layouts/app.blade.php --}}
@if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
        {{ session('success') }}
    </div>
@endif
```

```php
// Dans un contrôleur
return redirect()->route('auteur.articles.index')
    ->with('success', 'Article soumis avec succès !');
```

### Stack Front-end

| Technologie | Rôle |
|-------------|------|
| **Tailwind CSS 4** | Framework CSS utilitaire |
| **Alpine.js** | Interactivité (menus dropdown, hamburger) |
| **Vite** | Build tool (compilation CSS/JS) |

---

## 13. Validation des Données

### Form Requests

Laravel utilise des **Form Requests** pour séparer la logique de validation du contrôleur :

```php
// app/Http/Requests/StoreArticleRequest.php
class StoreArticleRequest extends FormRequest
{
    // Qui peut utiliser ce formulaire ?
    public function authorize(): bool
    {
        return $this->user() && $this->user()->hasRole('auteur', 'editeur_chef');
    }

    // Règles de validation
    public function rules(): array
    {
        return [
            'titre'       => 'required|string|max:255',
            'description' => 'required|string',
            'fichier_pdf' => 'required|file|mimes:pdf|max:10240', // 10 Mo max
        ];
    }

    // Messages d'erreur personnalisés en français
    public function messages(): array
    {
        return [
            'titre.required'       => 'Le titre est obligatoire.',
            'fichier_pdf.mimes'    => 'Le fichier doit être au format PDF.',
            'fichier_pdf.max'      => 'Le fichier ne doit pas dépasser 10 Mo.',
        ];
    }
}
```

### Validation de l'affectation des reviewers

```php
// app/Http/Requests/AssignReviewersRequest.php
public function rules(): array
{
    return [
        'reviewers'   => 'required|array|min:3',          // Minimum 3 reviewers
        'reviewers.*' => 'required|integer|exists:users,id', // Chaque ID doit exister
    ];
}

// Validation supplémentaire : vérifier que chaque ID est bien un reviewer
public function withValidator($validator): void
{
    $validator->after(function ($validator) {
        foreach ($this->reviewers as $reviewerId) {
            $user = User::find($reviewerId);
            if ($user && $user->role !== 'reviewer') {
                $validator->errors()->add('reviewers', "L'utilisateur n'est pas un reviewer.");
            }
        }
    });
}
```

### Contrainte d'unicité (un seul avis par reviewer par article)

Gérée à 2 niveaux :
1. **Base de données** : `UNIQUE(article_id, reviewer_id)` dans la migration
2. **Contrôleur** : Vérification avant insertion

```php
// Dans Reviewer\ReviewController::store()
$exists = Review::where('article_id', $article->id)
    ->where('reviewer_id', $user->id)
    ->exists();

if ($exists) {
    return back()->with('error', 'Vous avez déjà soumis une évaluation.');
}
```

---

## 14. Seeders & Données de Test

Le fichier `database/seeders/DatabaseSeeder.php` crée un jeu de données complet :

### Utilisateurs créés
- **1** éditeur en chef
- **2** éditeurs
- **4** reviewers
- **3** auteurs
- **2** lecteurs

### Articles créés (5)
| Article | Statut | Description |
|---------|--------|-------------|
| Algorithmes de tri | `publie` | Publié dans Vol. 2025-1 |
| IA et maladies des plantes | `publie` | Publié dans Vol. 2025-1 |
| Optimisation SQL | `en_evaluation` | 3 reviewers assignés, 2 reviews soumises |
| Blockchain et santé | `soumis` | En attente d'affectation |
| Cloud computing et PME | `correction_requise` | En attente de correction |

### Données annexes
- **3** assignments de reviewers pour l'article "Optimisation SQL"
- **2** reviews avec propositions différentes
- **4** notifications de test

---

## 15. Fonctionnalités Laravel Utilisées

### Récapitulatif technique

| Fonctionnalité | Fichier(s) | Description |
|----------------|-----------|-------------|
| **Migrations** | `database/migrations/` | Création et versioning du schéma de BDD |
| **Eloquent ORM** | `app/Models/` | Modèles avec relations (hasMany, belongsTo, belongsToMany) |
| **Relation réflexive** | `Article.php` | Un article qui pointe vers un autre article (versions) |
| **Route Model Binding** | `web.php` + Controllers | `Article $article` auto-résolu dans les paramètres |
| **Middleware** | `CheckRole.php` | Protection des routes par rôle |
| **Form Requests** | `app/Http/Requests/` | Validation séparée avec messages français |
| **File Upload** | `ArticleController::store()` | Upload PDF dans `storage/app/public/articles/` |
| **Storage Facade** | Contrôleurs | `Storage::disk('public')->download()` |
| **Named Routes** | `web.php` | `route('auteur.articles.index')` |
| **Route Groups** | `web.php` | Groupes par middleware, prefix, name |
| **Blade Templates** | `resources/views/` | Héritage, composants, directives (`@auth`, `@if`, etc.) |
| **Blade Components** | `<x-app-layout>` etc. | Composants réutilisables Breeze |
| **Flash Messages** | `session('success')` | Messages temporaires entre requêtes |
| **Pagination** | `->paginate(10)` | Pagination automatique Eloquent |
| **Query Scopes** | Contrôleurs | Filtres dynamiques (`where`, `whereIn`, etc.) |
| **Seeders** | `DatabaseSeeder.php` | Données de test reproductibles |
| **Auth (Breeze)** | `routes/auth.php` | Login, Register, Logout, Password Reset |
| **CSRF Protection** | `@csrf` dans formulaires | Protection contre les attaques CSRF |
| **Accessors** | Modèles | Propriétés calculées (`status_label`, `status_color`) |
| **JSON Casting** | `Notification.php` | `'payload' => 'array'` — JSON auto-converti |
| **Eager Loading** | Contrôleurs | `->with('auteur', 'reviews')` pour éviter le N+1 |
| **Mass Assignment** | `$fillable` | Protection contre l'assignation de masse |
| **Service Provider** | `AppServiceProvider.php` | Configuration MySQL (`defaultStringLength`) |
| **Vite Integration** | `vite.config.js` | Build CSS/JS avec Tailwind |

---

## 16. Comptes de Test

> Tous les comptes utilisent le mot de passe : **`password`**

| Rôle | Email | Username |
|------|-------|----------|
| 👑 Éditeur en Chef | `chef@journal.com` | `chef` |
| 📝 Éditeur 1 | `editeur1@journal.com` | `editeur1` |
| 📝 Éditeur 2 | `editeur2@journal.com` | `editeur2` |
| 🔍 Reviewer 1 | `reviewer1@journal.com` | `reviewer1` |
| 🔍 Reviewer 2 | `reviewer2@journal.com` | `reviewer2` |
| 🔍 Reviewer 3 | `reviewer3@journal.com` | `reviewer3` |
| 🔍 Reviewer 4 | `reviewer4@journal.com` | `reviewer4` |
| ✍️ Auteur 1 | `auteur1@journal.com` | `auteur1` |
| ✍️ Auteur 2 | `auteur2@journal.com` | `auteur2` |
| ✍️ Auteur 3 | `auteur3@journal.com` | `auteur3` |
| 📖 Lecteur 1 | `lecteur1@journal.com` | `lecteur1` |
| 📖 Lecteur 2 | `lecteur2@journal.com` | `lecteur2` |

### Scénario de test recommandé

1. **Connectez-vous en tant qu'auteur** (`auteur3@journal.com`) → Soumettez un article
2. **Connectez-vous en tant qu'éditeur** (`editeur1@journal.com`) → Affectez 3 reviewers
3. **Connectez-vous en tant que reviewer** (`reviewer1@journal.com`) → Déposez une évaluation
4. **Répétez** avec `reviewer2` et `reviewer3`
5. **Connectez-vous en tant que chef** (`chef@journal.com`) → Prenez la décision finale
6. **Si accepté**, publiez l'article
7. **Vérifiez** que l'article apparaît dans la liste publique
8. **Vérifiez** les notifications à chaque étape

---

*Documentation générée pour le projet TP Développement Web — M1 S2 — Avril 2026*
