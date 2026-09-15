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
