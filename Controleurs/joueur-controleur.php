<?php

declare(strict_types=1);

function afficherLeaderboard(PDO $pdo): void
{
    $joueurs = obtenirLeaderboard($pdo);
    $titrePage = 'Leaderboard';

    require __DIR__ . '/../Vues/leaderboard.php';
}

function afficherJoueur(PDO $pdo, int $id): void
{
    $joueur = obtenirJoueur($pdo, $id);

    if ($joueur === null) {
        afficherErreur('Joueur introuvable.', 404);
        return;
    }

    $parties = getPartiesJoueur($pdo, $id);
    $amis = obtenirAmis($pdo, $id);
    $utilisateur = utilisateurCourant();
    $peutAjouter = $utilisateur !== null
        && $utilisateur['id'] !== $id
        && !demandeExiste($pdo, $utilisateur['id'], $id);
    $titrePage = $joueur['username'];

    require __DIR__ . '/../Vues/joueurs/afficher.php';
}
