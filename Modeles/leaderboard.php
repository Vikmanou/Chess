<?php

declare(strict_types=1)

function getLeaderboard(PDO $pdo): array{
    $top = [];
        
    try {
        require __DIR__ . "/config/database.php"

        $request = $pdo->prepare(
            "SELECT username, elo
            FROM joueurs
            ORDER BY elo DESC
            LIMIT 10;"
        )
        $request->execute();
        $top = $request->fetchAll();
    } catch (Throwable $exception) {
        error_log($exception->getMessage());
    }

    return $top;
}