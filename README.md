# Échecs et bots

Ce projet vise à permettre à des personnes de jouer aux échecs contre l'ordinateur. Ce qui rend ce projet intéressant est sa capacité à calculer le ELO d'un joueur selon ses performances sans avoir à jouer contre une personne réelle.

Depuis le chapitre 4, l'application est orientée objet : un contrôleur frontal unique (`index.php`) assemble les objets, un `Routeur` distribue les requêtes, les modèles héritent d'une classe `Modele` qui partage une seule connexion PDO, et la classe `Vue` centralise le rendu dans un gabarit commun.

## Prérequis

- AMPPS
- PHP 8.2
- MySQL
- Xdebug 3 et l'extension PHP Debug de Visual Studio Code pour le débogage pas à pas.

## Installation

1. Récupérer le dépôt.
2. Démarrer Apache et MySQL dans AMPPS.
3. Exécuter `database/schema.sql` dans MySQL Workbench.
4. Exécuter ensuite `database/ajout-joueurs.sql` (les mots de passe sont déjà hachés).
5. Exécuter `database/ajout-parties.sql`.

Les comptes des données de démonstration utilisent le nom d'utilisateur affiché dans le classement (par exemple `MagnusFan21`) et partagent tous le mot de passe de démonstration `123`. Il ne s'agit d'aucun mot de passe réel : il ne sert qu'aux jeux de données locaux. Dans la base, les mots de passe sont conservés uniquement sous forme de haché produit par `password_hash()`; l'application ne stocke jamais de mot de passe en clair.

## Démarrage

Ajouter le bloc suivant dans le fichier de configuration Apache utilisé par AMPPS, en adaptant le chemin physique :

```apache
Alias /chess "C:/Projets/chess"

<Directory "C:/Projets/chess">
    Options -Indexes +FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>
```

`AllowOverride All` est nécessaire : le fichier `.htaccess` du projet active `mod_rewrite` et transforme les URL lisibles en paramètres pour le contrôleur frontal. Le module `mod_rewrite` doit être activé dans Apache.

Redémarrer ensuite Apache et démarrer MySQL dans AMPPS, puis ouvrir :

```text
http://localhost/chess/
```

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

## Compilation

Aucune compilation n'est nécessaire pour cette version.

## Tests

Aucun test automatisé pour cette version. Le code est vérifié avec `php -l` et manuellement dans le navigateur.

## Débogage

La configuration `.vscode/launch.json` écoute Xdebug sur le port `9003`. Démarrer **Écouter Xdebug avec AMPPS** dans Visual Studio Code, puis ajouter `XDEBUG_TRIGGER=1` à l'adresse pour suspendre une requête sur un point d'arrêt et suivre le trajet `index.php` → `Routeur` → contrôleur → modèle.

## Configuration

La connexion utilise les variables `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` et `DB_PASS`, avec les valeurs locales habituelles comme valeurs de repli.
