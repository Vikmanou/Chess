<?php

declare(strict_types=1);

$estConnecte = false;

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../Modeles/leaderboard.php';

$joueurs = [];
$erreur = null;

try {
    $pdo = obtenirPDO();
    $joueurs = getLeaderboard($pdo);
} catch (Throwable $e) {
    error_log($e->getMessage());
    $erreur = "Impossible de charger le classement.";
}

require_once __DIR__ . '/../Vues/leaderboard.php';