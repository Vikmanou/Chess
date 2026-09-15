<?php

declare(strict_types=1);

function afficherAccueil(): void
{
    $titrePage = 'Échecs et bots';

    require __DIR__ . '/../Vues/accueil.php';
}
