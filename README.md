# Échecs et bots

Ce projet vise à permettre à des personnes de jouer aux échecs contre l'ordinateur. Ce qui rend ce projet intéressant est sa capacité à calculer le ELO d'un joueur selon ses performances sans avoir à jouer contre une personne réelle.

## Prérequis

- AMPPS
- PHP 8.2
- MySQL

## Installation

1. Récupérer le dépôt.
2. Démarrer Apache et MySQL dans AMPPS.
3. Exécuter `database/schema.sql` dans MySQL Workbench.
4. Exécuter ensuite `database/ajout-joueurs.sql`.
5. Exécuter `database/ajout-parties.sql`.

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

Redémarrer ensuite Apache et démarrer MySQL dans AMPPS, puis ouvrir :

```text
http://localhost/chess/
```

## Compilation

Aucune compilation n'est nécessaire pour cette version.

## Tests

Aucun test automatisé pour cette version.

## Configuration

La connexion utilise les variables `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` et `DB_PASS`.
