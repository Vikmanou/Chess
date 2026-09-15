<?php

declare(strict_types=1);

require_once __DIR__ . '/config/securite.php';
require_once __DIR__ . '/Modeles/joueur-modele.php';
require_once __DIR__ . '/Controleurs/accueil-controleur.php';
require_once __DIR__ . '/Controleurs/joueur-controleur.php';
require_once __DIR__ . '/Controleurs/jouer-controleur.php';
require_once __DIR__ . '/Controleurs/recits-controleur.php';
require_once __DIR__ . '/Controleurs/erreur-controleur.php';

demarrerSession();
$action = $_GET['action'] ?? 'accueil';

try {
    require_once __DIR__ . '/config/database.php';

    switch ($action) {
        case 'accueil':
            afficherAccueil();
            break;

        case 'leaderboard':
            afficherLeaderboard($pdo);
            break;

        case 'jouer':
            afficherJouer();
            break;

        case 'partie':
            afficherPartie();
            break;

        case 'recits':
            afficherRecits();
            break;

        default:
            afficherErreur('Page introuvable.', 404);
    }
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    afficherErreur('Une erreur empêche le traitement de la demande.', 500);
}
