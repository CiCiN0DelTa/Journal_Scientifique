<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleReviewerAssignment;
use App\Models\Notification;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ─── 1. Éditeur en Chef ──────────────────────────
        $chef = User::create([
            'username' => 'chef',
            'name'     => 'Prof. Ahmed Benali',
            'email'    => 'chef@journal.com',
            'password' => Hash::make('password'),
            'role'     => 'editeur_chef',
        ]);

        // ─── 2. Éditeurs ─────────────────────────────────
        $editeur1 = User::create([
            'username' => 'editeur1',
            'name'     => 'Dr. Karim Mansouri',
            'email'    => 'editeur1@journal.com',
            'password' => Hash::make('password'),
            'role'     => 'editeur',
        ]);

        $editeur2 = User::create([
            'username' => 'editeur2',
            'name'     => 'Dr. Fatima Zahra',
            'email'    => 'editeur2@journal.com',
            'password' => Hash::make('password'),
            'role'     => 'editeur',
        ]);

        // ─── 3. Reviewers ────────────────────────────────
        $reviewer1 = User::create([
            'username' => 'reviewer1',
            'name'     => 'Dr. Mohamed Kaci',
            'email'    => 'reviewer1@journal.com',
            'password' => Hash::make('password'),
            'role'     => 'reviewer',
        ]);

        $reviewer2 = User::create([
            'username' => 'reviewer2',
            'name'     => 'Dr. Nadia Benmoussa',
            'email'    => 'reviewer2@journal.com',
            'password' => Hash::make('password'),
            'role'     => 'reviewer',
        ]);

        $reviewer3 = User::create([
            'username' => 'reviewer3',
            'name'     => 'Dr. Youcef Hadjali',
            'email'    => 'reviewer3@journal.com',
            'password' => Hash::make('password'),
            'role'     => 'reviewer',
        ]);

        $reviewer4 = User::create([
            'username' => 'reviewer4',
            'name'     => 'Dr. Amina Cherif',
            'email'    => 'reviewer4@journal.com',
            'password' => Hash::make('password'),
            'role'     => 'reviewer',
        ]);

        // ─── 4. Auteurs ──────────────────────────────────
        $auteur1 = User::create([
            'username' => 'auteur1',
            'name'     => 'Yacine Boudiaf',
            'email'    => 'auteur1@journal.com',
            'password' => Hash::make('password'),
            'role'     => 'auteur',
        ]);

        $auteur2 = User::create([
            'username' => 'auteur2',
            'name'     => 'Sara Hamidi',
            'email'    => 'auteur2@journal.com',
            'password' => Hash::make('password'),
            'role'     => 'auteur',
        ]);

        $auteur3 = User::create([
            'username' => 'auteur3',
            'name'     => 'Amine Toumi',
            'email'    => 'auteur3@journal.com',
            'password' => Hash::make('password'),
            'role'     => 'auteur',
        ]);

        // ─── 5. Lecteurs ─────────────────────────────────
        $lecteur1 = User::create([
            'username' => 'lecteur1',
            'name'     => 'Mehdi Larbi',
            'email'    => 'lecteur1@journal.com',
            'password' => Hash::make('password'),
            'role'     => 'lecteur',
        ]);

        $lecteur2 = User::create([
            'username' => 'lecteur2',
            'name'     => 'Lina Benyahia',
            'email'    => 'lecteur2@journal.com',
            'password' => Hash::make('password'),
            'role'     => 'lecteur',
        ]);

        // ─── 6. Articles de test ─────────────────────────

        // Article 1 : Publié
        $article1 = Article::create([
            'user_id_auteur' => $auteur1->id,
            'titre'          => 'Analyse comparative des algorithmes de tri en temps réel',
            'description'    => "Cet article présente une analyse comparative détaillée des algorithmes de tri les plus utilisés (QuickSort, MergeSort, HeapSort) dans un contexte de traitement en temps réel. Les résultats montrent que l'algorithme QuickSort optimisé offre les meilleures performances pour les jeux de données de taille moyenne, tandis que MergeSort reste supérieur pour les très grands volumes de données.\n\nMots-clés : algorithmes de tri, temps réel, performance, benchmark",
            'fichier_pdf'    => 'articles/sample.pdf',
            'status'         => 'publie',
            'volume'         => '2025-1',
            'published_at'   => now()->subDays(30),
        ]);

        // Article 2 : Publié
        $article2 = Article::create([
            'user_id_auteur' => $auteur2->id,
            'titre'          => 'Intelligence artificielle appliquée à la détection de maladies des plantes',
            'description'    => "Cette étude explore l'utilisation de réseaux de neurones convolutifs (CNN) pour la détection automatisée de maladies chez les plantes à partir d'images de feuilles. Le modèle proposé, basé sur l'architecture EfficientNet, atteint une précision de 97.3% sur un jeu de données de 50 000 images couvrant 38 catégories de maladies.\n\nMots-clés : vision par ordinateur, CNN, agriculture de précision, deep learning",
            'fichier_pdf'    => 'articles/sample.pdf',
            'status'         => 'publie',
            'volume'         => '2025-1',
            'published_at'   => now()->subDays(15),
        ]);

        // Article 3 : En évaluation
        $article3 = Article::create([
            'user_id_auteur' => $auteur1->id,
            'titre'          => 'Optimisation des requêtes SQL dans les bases de données distribuées',
            'description'    => "Cet article propose une nouvelle approche d'optimisation des requêtes SQL dans les systèmes de bases de données distribuées. La méthode repose sur un planificateur de requêtes adaptatif qui prend en compte la distribution des données, la latence réseau et la charge des nœuds pour minimiser le temps de réponse global.\n\nMots-clés : bases de données distribuées, optimisation SQL, planificateur adaptatif",
            'fichier_pdf'    => 'articles/sample.pdf',
            'status'         => 'en_evaluation',
        ]);

        // Article 4 : Soumis
        $article4 = Article::create([
            'user_id_auteur' => $auteur3->id,
            'titre'          => 'Blockchain et sécurité des données médicales : état de l\'art',
            'description'    => "Cet article dresse un état de l'art complet sur l'utilisation de la technologie blockchain pour sécuriser les données médicales sensibles. Nous analysons les principaux frameworks existants, leurs avantages et limitations, et proposons un modèle conceptuel pour un système de dossier médical électronique décentralisé.\n\nMots-clés : blockchain, santé numérique, sécurité des données, dossier médical électronique",
            'fichier_pdf'    => 'articles/sample.pdf',
            'status'         => 'soumis',
        ]);

        // Article 5 : Correction requise
        $article5 = Article::create([
            'user_id_auteur' => $auteur2->id,
            'titre'          => 'Étude de l\'impact du cloud computing sur la performance des PME',
            'description'    => "Cette recherche étudie l'impact de l'adoption du cloud computing sur la performance opérationnelle et financière des petites et moyennes entreprises (PME). L'enquête menée auprès de 150 PME algériennes révèle des gains significatifs en productivité et réduction des coûts IT.\n\nMots-clés : cloud computing, PME, transformation numérique, performance",
            'fichier_pdf'    => 'articles/sample.pdf',
            'status'         => 'correction_requise',
        ]);

        // ─── 7. Assignments pour Article 3 ───────────────
        ArticleReviewerAssignment::create([
            'article_id'  => $article3->id,
            'reviewer_id' => $reviewer1->id,
            'assigned_by' => $editeur1->id,
            'status'      => 'completed',
        ]);

        ArticleReviewerAssignment::create([
            'article_id'  => $article3->id,
            'reviewer_id' => $reviewer2->id,
            'assigned_by' => $editeur1->id,
            'status'      => 'completed',
        ]);

        ArticleReviewerAssignment::create([
            'article_id'  => $article3->id,
            'reviewer_id' => $reviewer3->id,
            'assigned_by' => $editeur1->id,
            'status'      => 'assigned',
        ]);

        // ─── 8. Reviews pour Article 3 ───────────────────
        Review::create([
            'article_id'   => $article3->id,
            'reviewer_id'  => $reviewer1->id,
            'proposition'  => 'acceptation',
            'observation'  => 'Excellent travail. L\'approche proposée est innovante et les résultats expérimentaux sont convaincants. Je recommande l\'acceptation sans réserve.',
            'submitted_at' => now()->subDays(3),
        ]);

        Review::create([
            'article_id'   => $article3->id,
            'reviewer_id'  => $reviewer2->id,
            'proposition'  => 'acceptation_sous_reserve_correction',
            'observation'  => 'L\'article est globalement bon mais nécessite quelques corrections mineures : (1) La section méthodologie manque de détails sur les conditions expérimentales, (2) Certaines références sont obsolètes et devraient être mises à jour.',
            'submitted_at' => now()->subDays(2),
        ]);

        // ─── 9. Notifications de test ────────────────────
        Notification::send(
            type: 'soumission_article',
            message: "Nouvel article soumis : \"Blockchain et sécurité des données médicales\" par Amine Toumi",
            recipientIds: [$chef->id, $editeur1->id, $editeur2->id],
            articleId: $article4->id,
            actorUserId: $auteur3->id
        );

        Notification::send(
            type: 'evaluation_terminee',
            message: "Dr. Mohamed Kaci a terminé son évaluation de l'article \"Optimisation des requêtes SQL\"",
            recipientIds: [$chef->id],
            articleId: $article3->id,
            actorUserId: $reviewer1->id
        );

        Notification::send(
            type: 'correction_demandee',
            message: "Des corrections sont demandées pour votre article \"Étude de l'impact du cloud computing\"",
            recipientIds: [$auteur2->id],
            articleId: $article5->id,
            actorUserId: $chef->id
        );

        Notification::send(
            type: 'publication_article',
            message: "Votre article \"Analyse comparative des algorithmes de tri\" a été publié !",
            recipientIds: [$auteur1->id],
            articleId: $article1->id,
            actorUserId: $chef->id
        );

        $this->command->info('✅ Base de données seedée avec succès !');
        $this->command->info('');
        $this->command->info('📋 Comptes de test (mot de passe : password) :');
        $this->command->info('   Éditeur en Chef : chef@journal.com');
        $this->command->info('   Éditeur 1      : editeur1@journal.com');
        $this->command->info('   Éditeur 2      : editeur2@journal.com');
        $this->command->info('   Reviewer 1     : reviewer1@journal.com');
        $this->command->info('   Reviewer 2     : reviewer2@journal.com');
        $this->command->info('   Reviewer 3     : reviewer3@journal.com');
        $this->command->info('   Reviewer 4     : reviewer4@journal.com');
        $this->command->info('   Auteur 1       : auteur1@journal.com');
        $this->command->info('   Auteur 2       : auteur2@journal.com');
        $this->command->info('   Auteur 3       : auteur3@journal.com');
        $this->command->info('   Lecteur 1      : lecteur1@journal.com');
        $this->command->info('   Lecteur 2      : lecteur2@journal.com');
    }
}
