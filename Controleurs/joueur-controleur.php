<?php

declare(strict_types=1);

function afficherLeaderboard(PDO $pdo): void
{
    $joueurs = obtenirLeaderboard($pdo);
    $titrePage = 'Leaderboard';

    require __DIR__ . '/../Vues/leaderboard.php';
}
