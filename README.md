# Échecs et bots

Application web pour suivre le classement ELO de joueurs d'échecs. Ce site offre un classement public, des profils avec photo, des comptes et une API.

Application publiée : https://chess-vikmanou.onrender.com/

## Prérequis

- Docker Desktop

## Installation

```bash
cp .env.example .env
docker compose up --build -d
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate:fresh --seed
```

`RECAPTCHA_SITE_KEY` et `RECAPTCHA_SECRET_KEY` dans `.env` ([console reCAPTCHA](https://www.google.com/recaptcha/admin/create), v2, domaine `localhost`).

## Démarrage

`http://localhost:8080`

Arrêt : `docker compose down`

Compte de demo local : `admin@admin.admin` / `admin`

## Tests

```bash
docker compose exec app php artisan test
```

Le CI compile l'interface Vue puis lance les tests.

## Commandes

- `docker compose exec app php artisan route:list --path=api` : afficher API
- `docker compose up -d` : démarrer sans reconstruire
- `docker compose up --build -d` : reconstruire après une modification du `Dockerfile`
- `docker compose down -v` : arrêter et supprimer la base (relancer ensuite `migrate:fresh --seed`)
- `docker compose exec app php artisan migrate:status` : afficher les migrations appliquées
- `docker compose exec app php artisan migrate:fresh --seed` : reconstruire la base locale avec les données de démonstration (supprime tout)

## Configuration

Voir `.env.example`. Variables importantes :

| Variable | Role |
| --- | --- |
| `APP_KEY`, `APP_URL` | Clé et adresse de l'application |
| `DB_*` | Connexion MySQL |
| `RECAPTCHA_SITE_KEY`, `RECAPTCHA_SECRET_KEY` | reCAPTCHA de l'inscription |
| `UPLOADS_DISK`, `AWS_*` | Stockage des photos (Supabase) |

## API

Headers : `Content-Type: application/json` et pour les écritures, `Authorization: Bearer <jeton>`.

| Methode et chemin | Paramètres | Access | Réponses |
| --- | --- | --- | --- |
| `POST /api/login` | `email`, `password` | Public, 6 par minute | 200 (`token`), 422, 429 |
| `POST /api/logout` | - | Jeton | 204, 401 |
| `GET /api/joueurs` | `page` | Public | 200 |
| `GET /api/joueurs/{id}` | - | Public | 200, 404 |
| `PUT /api/joueurs/{id}` | `username`, `email` | Propriétaire ou responsable | 200, 401, 403, 404, 422 |
| `GET /api/favorites` | `page` | Public | 200 |
| `GET /api/favorites/{id}` | - | Public | 200, 404 |
| `POST /api/favorites` | `game_id`, `note` | Jeton | 201, 401, 403, 422 |
| `PUT /api/favorites/{id}` | `game_id`, `note` | Propriétaire | 200, 401, 403, 404, 422 |
| `DELETE /api/favorites/{id}` | - | Propriétaire | 204, 401, 403, 404 |

Collection Postman : `testpostman/` -- TODO!!

## Déploiement

Render (`render.yaml`, `Dockerfile.prod`). Déploiement automatique de `main` quand le CI réussit. Les secrets sont définis chez render.

## Agent de développement

### Sonnet 5.5
- Reformuler les récit trop vagues
- Rédiger le README
- Écrire les seeders
- Corriger erreur connexion refusée MySQL
- Corriger `docker compose` introuvable sous WSL
- Ajouter la pagination
- Refuser la suppression d'un joueur qui a des parties
- Les fichiers `lang/`
- Corriger l'affichage de l'ELO d'un nouveau joueur sans historique
- Corriger un bouton caché par `@can` alors que la route n'est pas protégée
- Lier « Mon compte » au profil du joueur
- Écrire des tests
- Écrire les tests de l'API avec `Sanctum::actingAs()`
- Construire la collection Postman
- CSS
- Corriger les images perdues au redeploiement
- Retrouver un secret commité par erreur et le retirer de l'historique
- Créer l'étiquette `projet-final` et la branche de remise Rédiger les récits utilisateur initiaux.
