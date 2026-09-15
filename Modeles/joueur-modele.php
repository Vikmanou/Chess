<?php

declare(strict_types=1);

function obtenirLeaderboard(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT user_id, username, elo
         FROM joueurs
         ORDER BY elo DESC
         LIMIT 10'
    );
    $requete->execute();

    return $requete->fetchAll();
}

function obtenirJoueur(PDO $pdo, int $id): ?array
{
    $requete = $pdo->prepare(
        'SELECT user_id, username, elo, date_creation
         FROM joueurs
         WHERE user_id = :id'
    );
    $requete->execute(['id' => $id]);

    $joueur = $requete->fetch();

    return $joueur ?: null;
}

function obtenirJoueurParNom(PDO $pdo, string $nom): ?array
{
    $requete = $pdo->prepare(
        'SELECT user_id, username, elo, date_creation
         FROM joueurs
         WHERE username = :nom'
    );
    $requete->execute(['nom' => $nom]);

    $joueur = $requete->fetch();

    return $joueur ?: null;
}

function trouverParIdentifiant(PDO $pdo, string $identifiant): ?array
{
    $requete = $pdo->prepare(
        'SELECT user_id, username, password
         FROM joueurs
         WHERE username = :identifiant'
    );
    $requete->execute(['identifiant' => $identifiant]);

    $joueur = $requete->fetch();

    return $joueur ?: null;
}
