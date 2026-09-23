<?php

declare(strict_types=1);

/**
 * Chemin de base de l'application, par exemple « /chess/ ».
 * Sert à la fois à la balise <base> du gabarit et aux redirections.
 */
function urlBase(): string
{
    return rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';
}

/**
 * Redirige vers une URL lisible de l'application, comme « joueur/3 ».
 */
function rediriger(string $chemin): void
{
    header('Location: ' . urlBase() . ltrim($chemin, '/'));
    exit;
}
