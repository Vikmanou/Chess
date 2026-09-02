<?php

function lireVariable(string $nom): string
{
    $valeur = getenv($nom);

    if ($valeur === false || $valeur === '') {
        throw new RuntimeException("Variable d'environnement manquante : {$nom}");
    }

    return $valeur;
}

function obtenirPDO(): PDO
{
    $hote = lireVariable('DB_HOST');
    $port = lireVariable('DB_PORT');
    $nom = lireVariable('DB_NAME');
    $usager = lireVariable('DB_USER');
    $motDePasse = lireVariable('DB_PASS');

    $dsn = "mysql:host={$hote};port={$port};dbname={$nom};charset=utf8mb4";

    return new PDO($dsn, $usager, $motDePasse, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
