<?php

declare(strict_types=1);

function getPartiesJoueur(PDO $pdo, int $userId): array
{
    $parties = [];

    try {
        $request = $pdo->prepare(
            "SELECT j.game_id, j.started_at, j.ended_at,
                    n.username AS joueur_noir,
                    b.username AS joueur_blanc
            FROM jeux j
            JOIN joueurs n ON n.user_id = j.joueur_noir_id
            JOIN joueurs b ON b.user_id = j.joueur_blanc_id
            WHERE j.joueur_noir_id = :uid1 OR j.joueur_blanc_id = :uid2
            ORDER BY j.started_at DESC"
        );
        $request->execute(['uid1' => $userId, 'uid2' => $userId]);
        $parties = $request->fetchAll();
    } catch (Throwable $exception) {
        error_log($exception->getMessage());
    }

    return $parties;
}