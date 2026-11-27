# e-Absence

Application web Laravel de gestion des demandes d'autorisation d'absence pour la Direction des Systèmes d'Information (DSI) du Ministère de la Famille et de la Solidarité.

Elle permet aux agents de déposer et suivre leurs demandes en ligne, au DSI de les valider ou les refuser, et au secrétariat de consulter les statistiques.

## Prérequis

- PHP 8.1 ou supérieur (extensions `pdo_mysql` ou `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`)
- Composer 2.x
- MySQL / MariaDB (via XAMPP, WAMP, Laragon) ou SQLite

## Installation

1. Cloner ou extraire le projet, puis copier le fichier d'environnement :

```bash
cp .env.example .env
```

Sous Windows (CMD/PowerShell) :

```bash
copy .env.example .env
```

2. Configurer la base de données dans `.env` :

- **MySQL (par défaut)** : créer une base `absences_mfsnah` (`utf8mb4_unicode_ci`) dans phpMyAdmin, puis vérifier `DB_USERNAME` et `DB_PASSWORD` si besoin.
- **SQLite** : remplacer les variables `DB_*` par `DB_CONNECTION=sqlite` (le fichier `database/database.sqlite` est déjà présent).

3. Installer les dépendances et initialiser l'application :

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

L'application est accessible sur `http://localhost:8000`.

## Comptes de démonstration

Mot de passe commun : `password`

| Rôle | Email | Accès |
|---|---|---|
| Agent | `agent@mfsnah.gov.bf` | Dépôt, modification, suppression (si en attente) et suivi des demandes |
| DSI | `dsi@mfsnah.gov.bf` | Traitement des demandes (acceptation ou refus avec motif obligatoire) |
| Secrétaire | `secretaire@mfsnah.gov.bf` | Consultation de la liste des demandes et des statistiques |

Il est également possible de créer un compte agent depuis la page d'inscription.

## Fonctionnement

- **Agent** : soumet une demande avec dates, motif et justificatif (obligatoire pour certains motifs comme la maladie). La demande peut être modifiée ou supprimée tant qu'elle reste en attente. Une notification est reçue dès qu'une décision est prise.
- **DSI** : consulte les demandes à traiter, valide ou refuse en saisissant un motif de refus.
- **Secrétaire** : accède aux tableaux de bord et indicateurs sans pouvoir modifier le statut des demandes.

## Structure du projet

- `app/Enums/` : énumérations (`RoleAgent`, `StatutDemande`, `MotifAbsence`)
- `app/Http/Controllers/` : contrôleurs séparés par rôle (`Agent`, `Dsi`, `Secretaire`, `Auth`)
- `app/Http/Middleware/VerifierRole.php` : contrôle d'accès par rôle
- `app/Http/Requests/` : règles de validation des formulaires
- `app/Models/` : modèles `Agent` et `Demande`
- `app/Notifications/` : notification envoyée à l'agent après décision
- `app/Policies/` : autorisations sur les demandes
- `database/` : migrations, seeders et factories
- `resources/views/` : vues Blade (`layouts`, `components`, `auth`, `agent`, `dsi`, `secretaire`)
- `public/` : CSS, JS, images et librairies front dans `public/vendor/` (Bootstrap 5, Bootstrap Icons, ApexCharts, aucun build Node/npm requis)

## Dépannage

- **Erreur de cache ou page blanche** :
  ```bash
  php artisan cache:clear && php artisan view:clear && php artisan config:clear
  ```
- **Base de données inconnue (`Unknown database`)** : vérifier que MySQL est démarré et que la base `absences_mfsnah` existe.
- **Justificatifs en erreur 404** : exécuter `php artisan storage:link`.
- **Blocage Composer sur les avis de sécurité (`security advisories`)** :
  ```bash
  composer config policy.advisories.block false
  composer install
  ```

## Crédits

Interface basée sur Materio Bootstrap HTML Admin Template Free (licence MIT), avec Bootstrap Icons (MIT), ApexCharts (MIT) et les polices Source Sans 3 / Source Serif 4 (SIL OFL 1.1). Détails dans `public/vendor/THIRD-PARTY-NOTICES.md`.
