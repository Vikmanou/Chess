# Échecs et bots

Ce projet vise à permettre à des personnes de jouer aux échecs contre l'ordinateur. Ce qui rend ce projet intéressant est sa capacité à calculer le ELO d'un joueur selon ses performances sans avoir à jouer contre une personne réelle.

Depuis le chapitre 4, l'application est orientée objet : un contrôleur frontal unique (`index.php`) assemble les objets, un `Routeur` distribue les requêtes, les modèles héritent d'une classe `Modele` qui partage une seule connexion PDO, et la classe `Vue` centralise le rendu dans un gabarit commun.

## Prérequis

- Docker Desktop

## Installation

```powershell
Copy-Item .env.example .env
docker compose up --build -d
```

Ouvrir `http://localhost:8080`. MySQL est accessible sur `127.0.0.1:3307` (identifiants dans `.env`).

Les comptes de démonstration (ex. `MagnusFan21`) utilisent le mot de passe `123`.

### phpMyAdmin

```powershell
docker run -d --name pma --network chess_default -e PMA_HOST=db -p 8081:80 phpmyadmin
```

Ouvrir `http://localhost:8081` et entrer les identifiants du `.env`.

Le réseau s'appelle `<nom-du-dossier>_default` (vérifier avec `docker network ls`).

Pour arrêter phpMyAdmin: `docker rm -f pma`.

## Commandes

- `docker compose down` : arrêter.
- `docker compose down -v` : arrêter et supprimer la base.
- `docker compose up --build -d` : reconstruire après une modification du `Dockerfile`.

## Organisation du code

| Dossier | Rôle |
| --- | --- |
| `index.php` | Contrôleur frontal : charge les fichiers, instancie les objets et délègue au `Routeur`. |
| `config/` | `database.php` crée la connexion PDO; `securite.php` fournit le jeton CSRF; `url.php` calcule le chemin de base et les redirections. |
| `Routage/Routeur.php` | Déclare explicitement les actions permises, valide la méthode HTTP, le jeton CSRF et les identifiants. |
| `Modeles/` | `Modele` (classe de base avec la connexion PDO partagée et `executer()`), puis `Joueur`, `Partie` et `Ami`. |
| `Controleurs/` | `ControleurAccueil`, `ControleurJoueur`, `ControleurPartie`, `ControleurAmi`, `ControleurUtilisateur`, `ControleurErreur`. |
| `Services/Authentification.php` | Démarre la session, conserve l'utilisateur connecté, régénère l'identifiant de session, déconnecte. |
| `Vues/Vue.php` | Rend une vue partielle dans `Vues/gabarit.php`. Les vues ne contiennent ni SQL ni routage. |
| `Vues/` | Vues partielles regroupées par ressource (`joueurs/`, `parties/`, `amis/`, `utilisateurs/`). |

La table `joueurs` sert à la fois de table des joueurs et de table des comptes utilisateurs; la classe `Joueur` est donc aussi le modèle du compte utilisateur (`trouverParIdentifiant()`, `creer()`, `modifier()`).

## Routes disponibles

| URL | Méthode | Description |
| --- | --- | --- |
| `accueil` (ou `/`) | GET | Page d'accueil. |
| `recits` | GET | Liste des récits utilisateur. |
| `leaderboard` | GET | Classement des 10 meilleurs ELO. |
| `joueur/{id}` | GET | Profil d'un joueur, ses parties et ses amis. |
| `joueur-modifier/{id}` | GET | Formulaire de modification du profil, prérempli. |
| `joueur-enregistrer` | POST | Valide et enregistre la modification du profil. |
| `jouer` | GET | Choix de la difficulté du bot. |
| `partie` | POST | Partie en cours pour l'ELO de bot choisi. |
| `inscription` | GET, POST | Formulaire de création de compte et création du compte. |
| `connexion` | GET | Formulaire de connexion (redirige vers l'accueil si déjà connecté). |
| `authentifier` | POST | Vérifie l'identifiant et le mot de passe, ouvre la session. |
| `deconnexion` | POST | Ferme la session. |
| `demandes-amis` | GET | Demandes d'amis reçues et envoyées. |
| `ami-ajouter` | POST | Envoie une demande d'ami. |
| `accepter-ami` | POST | Accepte une demande reçue. |
| `confirmer-suppression-ami/{id}` | GET | Page de confirmation avant suppression. |
| `supprimer-ami` | POST | Supprime la relation d'amitié. |

Toute action d'écriture exige une requête `POST` accompagnée d'un jeton CSRF valide; sinon le routeur répond `405` ou `403`. Un identifiant non entier donne `400` et une action inconnue donne `404`.

## Tests

GitHub Actions construit l'image et exécute `php -l index.php` à chaque `push` et `pull_request`.