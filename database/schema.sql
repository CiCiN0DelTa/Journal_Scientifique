-- ============================================================
-- Journal Scientifique - Schéma de la Base de Données
-- Projet TP Développement Web - Laravel
-- Généré le : 2026-04-16
-- ============================================================

-- ============================================================
-- TABLE: users
-- Stocke tous les utilisateurs du système avec leurs rôles
-- ============================================================
CREATE TABLE `users` (
    `id`                 BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `username`           VARCHAR(255) NOT NULL UNIQUE,
    `name`               VARCHAR(255) NOT NULL,
    `email`              VARCHAR(255) NOT NULL UNIQUE,
    `email_verified_at`  TIMESTAMP NULL DEFAULT NULL,
    `password`           VARCHAR(255) NOT NULL,
    `role`               ENUM(
                            'editeur_chef',   -- Admin global du journal
                            'editeur',        -- Gère les soumissions, affecte les reviewers
                            'reviewer',       -- Évalue les articles assignés
                            'auteur',         -- Soumet et suit ses articles
                            'lecteur'         -- Consulte les articles publiés
                         ) NOT NULL DEFAULT 'lecteur',
    `remember_token`     VARCHAR(100) NULL,
    `created_at`         TIMESTAMP NULL DEFAULT NULL,
    `updated_at`         TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- TABLE: password_reset_tokens
-- Tokens pour la réinitialisation de mot de passe
-- ============================================================
CREATE TABLE `password_reset_tokens` (
    `email`       VARCHAR(255) NOT NULL PRIMARY KEY,
    `token`       VARCHAR(255) NOT NULL,
    `created_at`  TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- TABLE: sessions
-- Sessions utilisateurs (driver database)
-- ============================================================
CREATE TABLE `sessions` (
    `id`             VARCHAR(255) NOT NULL PRIMARY KEY,
    `user_id`        BIGINT UNSIGNED NULL,
    `ip_address`     VARCHAR(45) NULL,
    `user_agent`     TEXT NULL,
    `payload`        LONGTEXT NOT NULL,
    `last_activity`  INT NOT NULL,
    INDEX `sessions_user_id_index` (`user_id`),
    INDEX `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- TABLE: articles
-- Contient les articles scientifiques soumis
-- La colonne id_version_precedente permet de relier les
-- versions corrigées à leur version précédente (relation réflexive)
-- ============================================================
CREATE TABLE `articles` (
    `id`                      BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `id_version_precedente`   BIGINT UNSIGNED NULL,
        -- Référence vers la version précédente (relation réflexive)
    `user_id_auteur`          BIGINT UNSIGNED NOT NULL,
        -- L'auteur qui a soumis l'article
    `titre`                   VARCHAR(255) NOT NULL,
    `description`             TEXT NOT NULL,
        -- Résumé / abstract de l'article
    `fichier_pdf`             VARCHAR(255) NOT NULL,
        -- Chemin vers le fichier PDF dans storage/app/public
    `status`                  ENUM(
                                'soumis',              -- Vient d'être soumis
                                'en_evaluation',       -- Reviewers assignés, en cours d'évaluation
                                'correction_requise',  -- L'éditeur en chef demande des corrections
                                'accepte',             -- Accepté, prêt à être publié
                                'rejete',              -- Rejeté définitivement
                                'publie'               -- Publié et visible publiquement
                              ) NOT NULL DEFAULT 'soumis',
    `volume`                  VARCHAR(255) NULL,
        -- Numéro de volume (attribué à la publication)
    `published_at`            TIMESTAMP NULL DEFAULT NULL,
        -- Date de publication effective
    `created_at`              TIMESTAMP NULL DEFAULT NULL,
    `updated_at`              TIMESTAMP NULL DEFAULT NULL,

    -- Contraintes de clé étrangère
    CONSTRAINT `fk_articles_version_precedente`
        FOREIGN KEY (`id_version_precedente`) REFERENCES `articles`(`id`)
        ON DELETE SET NULL,

    CONSTRAINT `fk_articles_auteur`
        FOREIGN KEY (`user_id_auteur`) REFERENCES `users`(`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- TABLE: article_reviewer_assignments
-- Table pivot qui gère l'affectation des reviewers aux articles
-- Un article peut avoir ≥ 3 reviewers
-- Un reviewer peut être assigné à plusieurs articles
-- ============================================================
CREATE TABLE `article_reviewer_assignments` (
    `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `article_id`    BIGINT UNSIGNED NOT NULL,
    `reviewer_id`   BIGINT UNSIGNED NOT NULL,
        -- Le reviewer assigné
    `assigned_by`   BIGINT UNSIGNED NOT NULL,
        -- L'éditeur qui a fait l'affectation
    `status`        ENUM(
                        'assigned',      -- Assigné, en attente
                        'in_progress',   -- Le reviewer a commencé
                        'completed'      -- Évaluation terminée
                    ) NOT NULL DEFAULT 'assigned',
    `created_at`    TIMESTAMP NULL DEFAULT NULL,
    `updated_at`    TIMESTAMP NULL DEFAULT NULL,

    -- Un reviewer ne peut être assigné qu'une fois par article
    UNIQUE KEY `unique_article_reviewer` (`article_id`, `reviewer_id`),

    CONSTRAINT `fk_assignments_article`
        FOREIGN KEY (`article_id`) REFERENCES `articles`(`id`)
        ON DELETE CASCADE,

    CONSTRAINT `fk_assignments_reviewer`
        FOREIGN KEY (`reviewer_id`) REFERENCES `users`(`id`)
        ON DELETE CASCADE,

    CONSTRAINT `fk_assignments_editor`
        FOREIGN KEY (`assigned_by`) REFERENCES `users`(`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- TABLE: reviews
-- Évaluations des articles par les reviewers
-- Un reviewer ne peut donner qu'un seul avis par article
-- ============================================================
CREATE TABLE `reviews` (
    `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `article_id`    BIGINT UNSIGNED NOT NULL,
    `reviewer_id`   BIGINT UNSIGNED NOT NULL,
    `proposition`   ENUM(
                        'acceptation',                          -- Article accepté
                        'acceptation_sous_reserve_correction',  -- Accepté avec corrections mineures
                        'rejet'                                 -- Article rejeté
                    ) NOT NULL,
    `observation`   TEXT NOT NULL,
        -- Commentaire détaillé du reviewer
    `submitted_at`  TIMESTAMP NULL DEFAULT NULL,
        -- Date de soumission de l'évaluation
    `created_at`    TIMESTAMP NULL DEFAULT NULL,
    `updated_at`    TIMESTAMP NULL DEFAULT NULL,

    -- Contrainte d'unicité : un seul avis par reviewer par article
    UNIQUE KEY `unique_review_per_article` (`article_id`, `reviewer_id`),

    CONSTRAINT `fk_reviews_article`
        FOREIGN KEY (`article_id`) REFERENCES `articles`(`id`)
        ON DELETE CASCADE,

    CONSTRAINT `fk_reviews_reviewer`
        FOREIGN KEY (`reviewer_id`) REFERENCES `users`(`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- TABLE: notifications
-- Notifications du système, liées au workflow des articles
-- Une notification peut avoir plusieurs destinataires
-- ============================================================
CREATE TABLE `notifications` (
    `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `type`            ENUM(
                        'soumission_article',     -- Nouvel article soumis
                        'affectation_reviewer',   -- Reviewer assigné à un article
                        'evaluation_terminee',    -- Un reviewer a terminé son évaluation
                        'decision_finale',        -- Décision prise par l'éditeur en chef
                        'correction_demandee',    -- Corrections demandées à l'auteur
                        'publication_article'     -- Article publié
                      ) NOT NULL,
    `article_id`      BIGINT UNSIGNED NULL,
        -- L'article concerné par la notification
    `actor_user_id`   BIGINT UNSIGNED NULL,
        -- L'utilisateur qui a déclenché la notification
    `message`         TEXT NOT NULL,
        -- Texte de la notification visible par le destinataire
    `payload`         JSON NULL,
        -- Données supplémentaires en JSON (commentaires, etc.)
    `created_at`      TIMESTAMP NULL DEFAULT NULL,
    `updated_at`      TIMESTAMP NULL DEFAULT NULL,

    CONSTRAINT `fk_notifications_article`
        FOREIGN KEY (`article_id`) REFERENCES `articles`(`id`)
        ON DELETE CASCADE,

    CONSTRAINT `fk_notifications_actor`
        FOREIGN KEY (`actor_user_id`) REFERENCES `users`(`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- TABLE: notification_recipients
-- Destinataires des notifications
-- Permet de suivre qui a lu quoi
-- ============================================================
CREATE TABLE `notification_recipients` (
    `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `notification_id`  BIGINT UNSIGNED NOT NULL,
    `user_id`          BIGINT UNSIGNED NOT NULL,
    `is_read`          BOOLEAN NOT NULL DEFAULT FALSE,
        -- Indique si le destinataire a lu la notification
    `read_at`          TIMESTAMP NULL DEFAULT NULL,
        -- Date de lecture
    `created_at`       TIMESTAMP NULL DEFAULT NULL,
    `updated_at`       TIMESTAMP NULL DEFAULT NULL,

    -- Index pour optimiser les requêtes de notifications non lues
    INDEX `idx_user_read` (`user_id`, `is_read`),

    CONSTRAINT `fk_recipients_notification`
        FOREIGN KEY (`notification_id`) REFERENCES `notifications`(`id`)
        ON DELETE CASCADE,

    CONSTRAINT `fk_recipients_user`
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
-- RÉSUMÉ DES RELATIONS
-- ============================================================
-- users 1 ──── N articles           (un auteur a plusieurs articles)
-- users N ──── N articles            (via article_reviewer_assignments)
-- articles 1 ──── N reviews          (un article a plusieurs évaluations)
-- articles 1 ──── 1 articles         (relation réflexive pour versions)
-- articles 1 ──── N assignments      (un article a plusieurs reviewers)
-- reviews N ───── 1 users            (un reviewer par review)
-- notifications 1 ── N recipients    (une notification, N destinataires)
-- ============================================================
