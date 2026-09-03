<?php

declare(strict_types=1);

$estConnecte = false;

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../Modeles/jeux-modele.php';

$parties = [];
$erreur = null;

try {
    $pdo = obtenirPDO();
    //$parties =  TODO:
} catch (Throwable $e) {
    error_log($e->getMessage());
    $erreur = "Impossible de charger vos parties.";
}

require_once __DIR__ . '/../Vues/profil.php';