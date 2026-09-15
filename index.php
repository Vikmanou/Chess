<?php

declare(strict_types=1);

require_once __DIR__ . '/config/securite.php';
require_once __DIR__ . '/Modeles/joueur-modele.php';
require_once __DIR__ . '/Modeles/jeux-modele.php';
require_once __DIR__ . '/Modeles/ami-modele.php';
require_once __DIR__ . '/Controleurs/accueil-controleur.php';
require_once __DIR__ . '/Controleurs/joueur-controleur.php';
require_once __DIR__ . '/Controleurs/jouer-controleur.php';
require_once __DIR__ . '/Controleurs/ami-controleur.php';
require_once __DIR__ . '/Controleurs/utilisateur-controleur.php';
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

        case 'joueur':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null) {
                afficherErreur('Identifiant invalide.', 400);
                break;
            }

            afficherJoueur($pdo, $id);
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

        case 'connexion':
            afficherConnexion();
            break;

        case 'authentifier':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                afficherErreur('Méthode non permise.', 405);
                break;
            }

            if (!verifierJetonCsrf($_POST['jeton_csrf'] ?? null)) {
                afficherErreur('Requête refusée.', 403);
                break;
            }

            authentifier($pdo, $_POST);
            break;

        case 'deconnexion':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                afficherErreur('Méthode non permise.', 405);
                break;
            }

            if (!verifierJetonCsrf($_POST['jeton_csrf'] ?? null)) {
                afficherErreur('Requête refusée.', 403);
                break;
            }

            deconnecter();
            break;

        case 'demandes-amis':
            afficherDemandesAmis($pdo);
            break;

        case 'ami-ajouter':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                afficherErreur('Méthode non permise.', 405);
                break;
            }

            if (!verifierJetonCsrf($_POST['jeton_csrf'] ?? null)) {
                afficherErreur('Requête refusée.', 403);
                break;
            }

            ajouterAmiAction($pdo);
            break;

        case 'accepter-ami':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                afficherErreur('Méthode non permise.', 405);
                break;
            }

            if (!verifierJetonCsrf($_POST['jeton_csrf'] ?? null)) {
                afficherErreur('Requête refusée.', 403);
                break;
            }

            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null) {
                afficherErreur('Identifiant invalide.', 400);
                break;
            }

            accepterAmiAction($pdo, $id);
            break;

        case 'confirmer-suppression-ami':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null) {
                afficherErreur('Identifiant invalide.', 400);
                break;
            }

            confirmerSuppressionAmi($pdo, $id);
            break;

        case 'supprimer-ami':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                afficherErreur('Méthode non permise.', 405);
                break;
            }

            if (!verifierJetonCsrf($_POST['jeton_csrf'] ?? null)) {
                afficherErreur('Requête refusée.', 403);
                break;
            }

            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null) {
                afficherErreur('Identifiant invalide.', 400);
                break;
            }

            supprimerAmiAction($pdo, $id);
            break;

        default:
            afficherErreur('Page introuvable.', 404);
    }
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    afficherErreur('Une erreur empêche le traitement de la demande.', 500);
}
