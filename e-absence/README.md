# e-Absence — demandes d'autorisation d'absence

Ministère de la Famille et de la Solidarité
— Direction des Systèmes d'Information (DSI)

Application web Laravel qui numérise le circuit papier des demandes d'autorisation
d'absence : dépôt par l'agent, décision du DSI, suivi statistique par la secrétaire.

---

## 1. Ce qu'il faut avoir installé

| Outil | Version | Remarque |
|---|---|---|
| PHP | 8.1 ou plus | Fourni par XAMPP, WAMP ou Laragon |
| Composer | 2.x | https://getcomposer.org |
| MySQL / MariaDB | — | Facultatif : SQLite fonctionne aussi (voir § 2) |

Extensions PHP nécessaires (activées par défaut dans XAMPP) :
`pdo_mysql` (ou `pdo_sqlite`), `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`.

> **Important** : le dossier `vendor/` n'est pas dans l'archive, c'est normal pour un
> projet Laravel. La commande `composer install` du § 3 le télécharge.

---

## 2. Choisir la base de données

Le fichier `.env` (copié depuis `.env.example`, voir § 3) est configuré pour **MySQL**.

### Option A — MySQL (XAMPP / WAMP / Laragon)

1. Démarrez Apache et MySQL depuis le panneau de contrôle.
2. Ouvrez phpMyAdmin (http://localhost/phpmyadmin) et créez une base nommée
   `absences_mfsnah`, interclassement `utf8mb4_unicode_ci`.
3. Rien d'autre à modifier si votre MySQL utilise l'utilisateur `root` sans mot de passe.
   Sinon, ajustez `DB_USERNAME` et `DB_PASSWORD` dans `.env`.

### Option B — SQLite (aucun serveur à installer)

Dans `.env`, remplacez les six lignes `DB_*` par cette seule ligne :

```
DB_CONNECTION=sqlite
```

Le fichier `database/database.sqlite` est déjà fourni (vide).

---

## 3. Installation

Ouvrez le dossier du projet dans VS Code, puis un terminal (`Terminal > Nouveau terminal`)
et lancez les commandes dans l'ordre :

```bash
# 0. Créer le fichier de configuration (première installation uniquement)
copy .env.example .env

# 1. Télécharger les dépendances Laravel (nécessite une connexion internet)
composer install

# 2. Générer la clé de chiffrement de l'application
php artisan key:generate

# 3. Créer les tables et insérer les comptes de démonstration
php artisan migrate --seed

# 4. Rendre les justificatifs téléversés accessibles depuis le navigateur
php artisan storage:link

# 5. Démarrer le serveur
php artisan serve
```

Puis ouvrez **http://localhost:8000** dans votre navigateur.

---

## 4. Comptes de démonstration

Mot de passe identique pour les trois comptes : **`password`**

| Rôle | Email | Ce qu'il peut faire |
|---|---|---|
| Agent | `agent@mfsnah.gov.bf` | Déposer, modifier, supprimer et suivre ses demandes |
| DSI | `dsi@mfsnah.gov.bf` | Accepter ou refuser les demandes reçues |
| Secrétaire | `secretaire@mfsnah.gov.bf` | Consulter les statistiques et la liste des demandes |

Vous pouvez aussi créer un nouveau compte agent depuis la page d'inscription.

---

## 5. Parcours à tester

1. Connectez-vous en **agent**, déposez une demande (choisissez le motif « Maladie » :
   le justificatif devient obligatoire). La demande passe au statut « En attente ».
2. Toujours en agent, modifiez puis consultez cette demande depuis l'historique.
3. Déconnectez-vous, connectez-vous en **DSI** : la demande apparaît dans « À traiter ».
   Acceptez-la, ou refusez-la — dans ce cas un motif de refus vous est demandé.
4. Reconnectez-vous en **agent** : la cloche en haut à droite affiche la notification,
   et le motif du refus s'affiche sur le détail de la demande.
5. Connectez-vous en **secrétaire** : les compteurs et le graphique reflètent les
   décisions prises. Aucun bouton d'acceptation ou de refus ne lui est proposé.

---

## 6. Organisation du code

```
app/
├── Enums/                  RoleAgent, StatutDemande, MotifAbsence
├── Http/
│   ├── Controllers/
│   │   ├── Agent/          CRUD des demandes de l'agent
│   │   ├── Auth/           Inscription et connexion
│   │   ├── Dsi/            Réception et traitement des demandes
│   │   └── Secretaire/     Statistiques et consultation
│   ├── Middleware/
│   │   └── VerifierRole    Restreint une route à un ou plusieurs rôles
│   └── Requests/           Validation des formulaires
├── Models/                 Agent, Demande (entités du MCD)
├── Notifications/          Notification envoyée à l'agent après décision
└── Policies/               Qui peut voir, modifier, supprimer, traiter

database/
├── factories/              Génération de données de test
├── migrations/             Tables agents, demandes, notifications
└── seeders/                Comptes de démonstration

resources/views/
├── layouts/                app (avec menu), guest (accueil avec photo), erreur
├── components/             sidebar, header, stat-card, badge, card, data-table…
├── auth/                   login, register
├── agent/ dsi/ secretaire/ Pages propres à chaque acteur
└── notifications/

public/
├── css/app.css             Charte graphique (reprise du projet de référence) + ajouts e-Absence
├── js/app.js               Menu mobile, confirmations, affichage du mot de passe
├── images/                 Photo de l'accueil, armoiries
└── vendor/                 Bootstrap 5, Bootstrap Icons, ApexCharts, polices (aucun npm requis)
```

---

## 7. Correspondance avec le cahier des charges

| Exigence | Où c'est traité |
|---|---|
| Trois acteurs aux droits distincts (§ 2) | `VerifierRole`, `RoleAgent`, groupes de routes |
| L'agent modifie/supprime tant que la demande est en attente (§ 2) | `DemandePolicy::update()`, `Demande::estModifiable()` |
| La secrétaire ne décide pas (§ 2) | Aucune route de traitement sous `secretaire.` |
| Statut « En attente » à la création (§ 3) | `Agent\DemandeController::store()` |
| Motif obligatoire en cas de refus (§ 3) | `RefusDemandeRequest` |
| Notification de l'agent (§ 3) | `DemandeTraiteeNotification`, cloche de la barre supérieure |
| Historique conservé (§ 3) | `agent/demandes/index.blade.php` |
| Trois statuts (§ 3.1) | `StatutDemande` |
| Formulaire : dates, motif, justificatif (§ 4) | `DemandeRequest`, `_formulaire.blade.php` |
| Justificatif obligatoire selon le motif (§ 4) | `MotifAbsence::justificatifObligatoire()` |
| Champs du compte agent (§ 5) | Migration `agents`, `InscriptionRequest` |
| MCD Agent (1,n) — Demande (1,1) (§ 7) | Clé étrangère `demandes.agent_id` |
| Framework Laravel (§ 8) | Laravel 10 |
| Template HTML découpé en vues Blade (§ 8) | Gabarit Materio (Bootstrap 5) découpé en composants Blade sous `resources/views/components/` |
| Responsive (§ 8) | Grille Bootstrap 5, menu latéral repliable sur mobile, tableaux défilants |

---

## 8. En cas de problème

**« Please provide a valid cache path »** ou page blanche
Les dossiers de cache sont peut-être vides. Lancez :
```bash
php artisan cache:clear && php artisan view:clear && php artisan config:clear
```

**« SQLSTATE[HY000] [1049] Unknown database »**
La base `absences_mfsnah` n'a pas été créée dans phpMyAdmin (§ 2), ou MySQL n'est pas démarré.

**« No application encryption key has been specified »**
Vous avez sauté l'étape `php artisan key:generate`.

**Les justificatifs renvoient une erreur 404**
Vous avez sauté l'étape `php artisan storage:link`.

**« Your requirements could not be resolved… security advisories »**
Votre version de Composer bloque Laravel 10. Le `composer.json` fourni lève déjà ce blocage ;
si le message apparaît malgré tout, lancez `composer config policy.advisories.block false`
puis de nouveau `composer install`.

**Les styles ne s'affichent pas**
Vérifiez que le dossier `public/vendor/` est bien présent après décompression, et
accédez au site par `http://localhost:8000` (commande `php artisan serve`) plutôt que
par un chemin de fichier.

---

## 9. Crédits

Socle d'interface : **Materio Bootstrap HTML Admin Template Free** (© ThemeSelection, licence MIT).
Icônes : Bootstrap Icons (MIT). Graphiques : ApexCharts (MIT).
Polices : Source Sans 3 et Source Serif 4 (SIL Open Font License 1.1).
Le détail figure dans `public/vendor/THIRD-PARTY-NOTICES.md`.

La charte graphique de l'application (palette verte, composants Blade, feuille `public/css/app.css`)
est propre à e-Absence.
