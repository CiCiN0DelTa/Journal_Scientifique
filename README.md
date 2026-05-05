# 📚 Journal Scientifique

Application web Laravel pour la gestion du cycle de vie des articles scientifiques.

## ⚡ Installation Rapide

### Prérequis
- **WAMP** installé et démarré (MySQL + PHP)
- **Composer** installé ([getcomposer.org](https://getcomposer.org))
- **Node.js** installé ([nodejs.org](https://nodejs.org))

### Étapes

```bash
# 1. Installer les dépendances PHP
composer install

# 2. Installer les dépendances JS
npm install

# 3. Copier la configuration
copy .env.example .env

# 4. Générer la clé de l'application
php artisan key:generate

# 5. Créer la base de données dans phpMyAdmin :
#    → Ouvrir http://localhost/phpmyadmin
#    → Cliquer "Nouvelle base de données"
#    → Nom : journal_scientifique
#    → Interclassement : utf8mb4_unicode_ci
#    → Cliquer "Créer"

# 6. Lancer les migrations + données de test
php artisan migrate:fresh --seed

# 7. Créer le lien de stockage des fichiers
php artisan storage:link

# 8. Compiler les assets (CSS/JS)
npm run build

# 9. Lancer le serveur
php artisan serve
```

➡️ Ouvrir **http://127.0.0.1:8000**

### Comptes de test (mot de passe : `password`)

| Rôle | Email |
|------|-------|
| 👑 Éditeur en Chef | `chef@journal.com` |
| 📝 Éditeur | `editeur1@journal.com` |
| 🔍 Reviewer | `reviewer1@journal.com` |
| ✍️ Auteur | `auteur1@journal.com` |
| 📖 Lecteur | `lecteur1@journal.com` |

## 📖 Documentation

Voir le fichier [`documentation.md`](documentation.md) pour la documentation complète du projet.
