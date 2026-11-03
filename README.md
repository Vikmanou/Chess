# Échecs et bots

Ce projet vise à permettre à des personnes de jouer aux échecs contre l'ordinateur. Ce qui rend ce projet intéressant est sa capacité à calculer le ELO d'un joueur selon ses performances sans avoir à jouer contre une personne réelle.

Depuis le chapitre 6, l'application est reconstruite avec Laravel 12 (PHP 8.2) dans Docker. L'ancienne application PHP MVC reste disponible sous l'étiquette `projet-chapitre-04`.

Depuis le chapitre 7, la ressource des joueurs est reconstruite avec Eloquent, un contrôleur de ressource et Blade : classement paginé, profil, création, modification et suppression.

Depuis le chapitre 9, l'application gère les comptes : inscription protégée par reCAPTCHA v2, connexion, déconnexion, page « Mon compte », section réservée au responsable et modification d'un profil réservée à son propriétaire.

## Prérequis

- Docker Desktop

## Installation

1. Démarrer Docker Desktop et ouvrir un terminal à la racine du dépôt.
2. Copier le fichier d'environnement et vérifier ses valeurs (`.env` reste hors de Git) :

   ```powershell
   Copy-Item .env.example .env
   ```

   ```bash
   cp ./env.example .env
   ```

3. Vérifier la configuration et démarrer les conteneurs :

   ```powershell
   docker compose config --quiet
   docker compose up --build -d
   ```

   Créer une paire de clés dans la [console reCAPTCHA](https://www.google.com/recaptcha/admin/create) : Challenge (v2), case « I'm not a robot », domaine `localhost`. Inscrire les valeurs dans `RECAPTCHA_SITE_KEY` et `RECAPTCHA_SECRET_KEY` du `.env`. Dans `.env.example`, ces noms restent sans valeur.

4. Installer les dépendances, générer la clé de l'application, créer les tables et insérer les données de démonstration :

   ```powershell
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate:fresh --seed
   ```

5. Vérifier :

   ```powershell
   docker compose exec app php artisan migrate:status
   docker compose ps
   ```

Ouvrir `http://localhost:8080/joueurs`. MySQL est accessible sur `127.0.0.1:3307` (identifiants dans `.env`).

Le `composer install` du `Dockerfile` crée `vendor/` dans l'image, mais le montage du dossier du projet le masque : il faut donc le relancer dans le conteneur. Ne pas régénérer `APP_KEY` à chaque démarrage.

### phpMyAdmin

```powershell
docker run -d --name pma --network chess_default -e PMA_HOST=db -p 8081:80 phpmyadmin
```

Ouvrir `http://localhost:8081` et entrer les identifiants du `.env`.

Le réseau s'appelle `<nom-du-dossier>_default` (vérifier avec `docker network ls`).

Pour arrêter phpMyAdmin : `docker rm -f pma`.

## Commandes

- `docker compose up -d` : démarrer.
- `docker compose down` : arrêter (les données MySQL sont conservées dans le volume `laravel_mysql_data`).
- `docker compose down -v` : arrêter et supprimer la base. Relancer ensuite `php artisan migrate`.
- `docker compose up --build -d` : reconstruire après une modification du `Dockerfile` ou de la configuration Apache.
- `docker compose exec app php artisan migrate:status` : afficher les migrations appliquées.
- `docker compose exec app php artisan migrate:fresh --seed` : reconstruire la base locale jetable avec les données de démonstration (supprime toutes les données).
- `docker compose exec app php artisan route:list --path=joueurs` : afficher les routes des joueurs.

## Données de démonstration

`DatabaseSeeder` crée 16 joueurs : `MagnusFan21`, 14 adversaires et `NouveauJoueur`. Chacun des 14 adversaires a une partie terminée contre `MagnusFan21`, avec un historique dont l'ELO final correspond à son ELO actuel. `MagnusFan21` a aussi une partie en cours. Le cas limite est `NouveauJoueur` : il n'a ni historique ni partie et peut donc être supprimé par son propriétaire, comme tout autre joueur sans partie. Tous les comptes partagent le mot de passe de démonstration `password`.

| Compte | Courriel | Rôle |
| --- | --- | --- |
| `MagnusFan21` | `magnus@example.test` | Responsable (`manager`) |
| `NouveauJoueur` | `nouveau@example.test` | Membre (`member`) |

Un compte créé par l'inscription reçoit toujours le rôle `member`. La colonne `role` n'est pas dans `$fillable` et le formulaire ne propose aucun choix de rôle.

## Routes principales

| URL | Méthode | Contrôleur | Description |
| --- | --- | --- | --- |
| `/` | GET | `JoueurController@index` | Accueil public : classement paginé des joueurs. |
| `/joueurs` | GET | `JoueurController@index` | Classement paginé des joueurs (10 par page, ELO décroissant). |
| `/joueurs/{joueur}` | GET | `JoueurController@show` | Profil public : ELO, évolution, nombre de parties et parties récentes. 404 si absent. |
| `/joueurs/{joueur}/edit` | GET | `JoueurController@edit` | Formulaire de modification prérempli. Connexion et propriétaire requis. |
| `/joueurs/{joueur}` | PATCH | `JoueurController@update` | Valide (`ModifierJoueurRequest`) et modifie le profil. Connexion et propriétaire requis. |
| `/joueurs/{joueur}` | DELETE | `JoueurController@destroy` | Supprime le joueur, ou refuse s'il a des parties. Connexion et propriétaire requis. |
| `/joueurs/{joueur}/image` | DELETE | `JoueurController@destroyImage` | Supprime la photo de profil. Connexion et propriétaire requis. |
| `/inscription` | GET, POST | `InscriptionController` | Inscription avec confirmations et reCAPTCHA. Réservée aux personnes non connectées. |
| `/connexion` | GET, POST | `AuthController` | Connexion, limitée à six tentatives par minute. Réservée aux personnes non connectées. |
| `/deconnexion` | POST | `AuthController@logout` | Ferme la session. |
| `/compte` | GET | `CompteController@show` | « Mon compte » : données et parties de la personne connectée. |
| `/administration` | GET | `AdministrationController@index` | Liste des comptes, réservée au responsable (`EnsureManager`). |
| `/recits` | GET | - | Page des récits utilisateur. |

Les écritures passent par des formulaires `POST` avec `@csrf` (et `@method` pour `PATCH`/`DELETE`); aucune n'utilise `GET`. Le courriel n'est pas affiché sur le profil public. Chaque opération n'effectue qu'une seule écriture, donc aucune transaction n'est nécessaire.

## Authentification et autorisation

- `auth` exige une connexion et redirige sinon vers `/connexion`; `guest` redirige une personne déjà connectée vers l'accueil.
- `EnsureManager` répond 403 à tout compte qui n'a pas le rôle responsable, même si l'adresse est saisie directement.
- `UserPolicy` réserve la modification et la suppression d'un profil à son propriétaire. Un autre compte reçoit 403, même s'il est responsable. Le contrôleur vérifie cette règle avec `Gate::authorize()`; `@can` ne fait que cacher les boutons.
- Le jeton reCAPTCHA est vérifié côté serveur avant la création du compte. La clé secrète reste dans `.env`, hors de Git.

## Schéma de la base

Les tables sont créées par les migrations de `database/migrations`, et non par des scripts SQL.

| Table | Rôle | Clés étrangères (règle de suppression) |
| --- | --- | --- |
| `users` | Comptes des joueurs (`username`, `email`, `password`, `elo`, `role`). | - |
| `games` | Parties entre deux joueurs. | `black_player_id`, `white_player_id` → `users` (RESTRICT) |
| `elo_histories` | Évolution de l'ELO d'un joueur. | `user_id` → `users` (CASCADE), `game_id` → `games` (SET NULL) |
| `friendships` | Demandes d'amis et amitiés. | `user_id`, `friend_id` → `users` (CASCADE) |
| `favorites` | Parties favorites d'un joueur. | `user_id` → `users` (CASCADE), `game_id` → `games` (CASCADE) |

## Récits utilisateur

Les récits sont aussi affichés sur la page `/recits`. Le récit 11 ajoute la suppression, qui ne faisait pas partie des récits initiaux.

1. En tant qu'utilisateur, je veux pouvoir jouer aux échecs contre l'ordinateur pour m'améliorer sans avoir besoin d'un adversaire humain.
   - Une partie peut être lancée contre le bot depuis la page de jeu.
   - Seuls les coups légaux sont acceptés.
   - La partie se termine par un échec et mat, une nulle ou un abandon, et le résultat est enregistré.
2. **Complété** - En tant qu'utilisateur, je veux pouvoir créer un compte pour accumuler mon ELO et le conserver entre les sessions.
   - Le nom d'utilisateur et le courriel sont obligatoires et uniques.
   - Le mot de passe est conservé uniquement sous forme hachée.
   - Un nouveau compte commence avec un ELO de 1200.
3. **Complété** - En tant qu'utilisateur, je veux pouvoir me connecter à mon compte pour retrouver mon ELO et mon historique de parties.
   - Un identifiant ou un mot de passe invalide affiche un message d'erreur, sans préciser lequel est faux.
   - Une connexion réussie ouvre une session et redirige vers l'accueil.
   - L'utilisateur connecté peut se déconnecter.
4. **Complété** - En tant qu'utilisateur, je veux pouvoir modifier mon profil pour corriger mon nom d'utilisateur et mon courriel sans créer un nouveau compte.
   - Le formulaire est prérempli avec les valeurs actuelles.
   - Le nom d'utilisateur et le courriel restent uniques après la modification.
   - Seul le propriétaire du profil peut le modifier.
5. En tant qu'utilisateur, je veux pouvoir choisir la difficulté du bot pour m'entraîner à mon niveau et progresser graduellement.
   - Plusieurs niveaux de difficulté sont proposés avant la partie.
   - Le niveau choisi détermine l'ELO du bot pour la partie.
6. En tant qu'utilisateur, je veux que mon ELO soit calculé automatiquement après chaque partie pour avoir une mesure objective de mon niveau.
   - L'ELO est mis à jour selon le résultat et l'ELO du bot.
   - L'ELO avant et après la partie est enregistré dans l'historique.
7. **Complété** - En tant qu'utilisateur, je veux pouvoir voir le classement général des joueurs pour savoir où je me situe sur la plateforme.
   - Le classement affiche les joueurs par ELO décroissant, avec les 10 meilleurs sur la première page.
   - Chaque nom mène au profil du joueur.
8. **Complété** - En tant qu'utilisateur, je veux pouvoir voir mon profil pour suivre mon évolution ELO et mes statistiques personnelles.
   - Le profil affiche l'ELO actuel et son évolution.
   - Le profil affiche le nombre de parties jouées.
9. **Complété** - En tant qu'utilisateur, je veux pouvoir voir le profil des autres utilisateurs pour consulter leur ELO et leurs statistiques.
   - Le profil d'un autre joueur est accessible sans pouvoir le modifier.
   - Un joueur inexistant affiche une erreur 404.
10. En tant qu'utilisateur, je veux pouvoir voir l'historique de mes parties pour analyser mes performances et identifier mes erreurs.
    - Les parties sont listées de la plus récente à la plus ancienne.
    - Chaque partie indique l'adversaire, la date et le résultat.
11. **Complété** - En tant qu'utilisateur, je veux pouvoir supprimer un compte pour retirer un joueur qui n'a jamais joué.
    - La suppression se fait par un formulaire (méthode DELETE), jamais par un lien GET.
    - Un joueur ayant des parties ne peut pas être supprimé, afin de conserver l'historique de ses adversaires.
    - Un message confirme la suppression ou explique le refus.

## Intégration continue

GitHub Actions construit l'image Laravel et exécute `php -l public/index.php` à chaque `push` et `pull_request`.
