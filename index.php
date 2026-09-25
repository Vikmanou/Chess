<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/securite.php';
require_once __DIR__ . '/config/url.php';
require_once __DIR__ . '/Modeles/Joueur.php';
require_once __DIR__ . '/Modeles/Partie.php';
require_once __DIR__ . '/Modeles/Ami.php';
require_once __DIR__ . '/Services/Authentification.php';
require_once __DIR__ . '/Vues/Vue.php';
require_once __DIR__ . '/Controleurs/ControleurErreur.php';
require_once __DIR__ . '/Controleurs/ControleurAccueil.php';
require_once __DIR__ . '/Controleurs/ControleurJoueur.php';
require_once __DIR__ . '/Controleurs/ControleurPartie.php';
require_once __DIR__ . '/Controleurs/ControleurAmi.php';
require_once __DIR__ . '/Controleurs/ControleurUtilisateur.php';
require_once __DIR__ . '/Routage/Routeur.php';

$authentification = new Authentification();
$joueurs = new Joueur($pdo);
$parties = new Partie($pdo);
$amis = new Ami($pdo);
$vue = new Vue($authentification);
$controleurErreur = new ControleurErreur($vue);
$controleurAccueil = new ControleurAccueil($vue);
$controleurJoueur = new ControleurJoueur($joueurs, $parties, $amis, $authentification, $vue, $controleurErreur);
$controleurPartie = new ControleurPartie($vue);
$controleurAmi = new ControleurAmi($amis, $joueurs, $authentification, $vue, $controleurErreur);
$controleurUtilisateur = new ControleurUtilisateur($joueurs, $authentification, $vue);
$routeur = new Routeur(
    $controleurAccueil,
    $controleurJoueur,
    $controleurPartie,
    $controleurAmi,
    $controleurUtilisateur,
    $controleurErreur
);

try {
    $routeur->router();
} catch (InvalidArgumentException $exception) {
    $statut = in_array($exception->getCode(), [400, 404], true) ? $exception->getCode() : 400;
    $controleurErreur->afficher($exception->getMessage(), $statut);
} catch (RuntimeException $exception) {
    if (in_array($exception->getCode(), [403, 405], true)) {
        $controleurErreur->afficher($exception->getMessage(), $exception->getCode());
    } else {
        error_log($exception->getMessage());
        $controleurErreur->afficher('Une erreur empêche le traitement de la demande.', 500);
    }
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    $controleurErreur->afficher('Une erreur empêche le traitement de la demande.', 500);
}
