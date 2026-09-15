<?php

declare(strict_types=1);

$hote = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '3306';
$nomBD = getenv('DB_NAME') ?: 'chess';
$utilisateur = getenv('DB_USER') ?: 'root';
$motDePasse = getenv('DB_PASS');

if ($motDePasse === false) {
    $motDePasse = 'mysql';
}

$dsn = "mysql:host={$hote};port={$port};dbname={$nomBD};charset=utf8mb4";

$pdo = new PDO($dsn, $utilisateur, $motDePasse, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
