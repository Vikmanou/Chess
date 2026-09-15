<?php

declare(strict_types=1);

function afficherJouer(): void
{
    $titrePage = 'Jouer';

    require __DIR__ . '/../Vues/jouer.php';
}

function afficherPartie(): void
{
    $eloBrut = (int) ($_POST['elo_bot'] ?? 1200);
    $eloBrut = (int) round($eloBrut / 50) * 50;
    $eloBot = max(200, min(3200, $eloBrut));
    $titrePage = 'Partie en cours';

    require __DIR__ . '/../Vues/partie.php';
}
