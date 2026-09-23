<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/securite.php';
require_once __DIR__ . '/Modeles/Joueur.php';
require_once __DIR__ . '/Modeles/Partie.php';
require_once __DIR__ . '/Modeles/Ami.php';
require_once __DIR__ . '/Vues/Vue.php';
require_once __DIR__ . '/Controleurs/ControleurErreur.php';
require_once __DIR__ . '/Controleurs/ControleurAccueil.php';
require_once __DIR__ . '/Controleurs/ControleurJoueur.php';
require_once __DIR__ . '/Controleurs/ControleurPartie.php';
require_once __DIR__ . '/Controleurs/ControleurAmi.php';
require_once __DIR__ . '/Controleurs/utilisateur-controleur.php';

demarrerSession();

$joueurs = new Joueur($pdo);
$parties = new Partie($pdo);
$amis = new Ami($pdo);
$vue = new Vue();
$controleurErreur = new ControleurErreur($vue);
$controleurAccueil = new ControleurAccueil($vue);
$controleurJoueur = new ControleurJoueur($joueurs, $parties, $amis, $vue, $controleurErreur);
$controleurPartie = new ControleurPartie($vue);
$controleurAmi = new ControleurAmi($amis, $joueurs, $vue, $controleurErreur);

$action = $_GET['action'] ?? 'accueil';

try {
    switch ($action) {
        case 'accueil':
            $controleurAccueil->index();
            break;

        case 'recits':
            $controleurAccueil->recits();
            break;

        case 'leaderboard':
            $controleurJoueur->leaderboard();
            break;

        case 'joueur':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null) {
                $controleurErreur->afficher('Identifiant invalide.', 400);
                break;
            }

            $controleurJoueur->afficher($id);
            break;

        case 'jouer':
            $controleurPartie->choisirDifficulte();
            break;

        case 'partie':
            $controleurPartie->jouer($_POST);
            break;

        case 'connexion':
            afficherConnexion();
            break;

        case 'authentifier':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $controleurErreur->afficher('Méthode non permise.', 405);
                break;
            }

            if (!verifierJetonCsrf($_POST['jeton_csrf'] ?? null)) {
                $controleurErreur->afficher('Requête refusée.', 403);
                break;
            }

            authentifier($pdo, $_POST);
            break;

        case 'deconnexion':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                $controleurErreur->afficher('Méthode non permise.', 405);
                break;
            }

            if (!verifierJetonCsrf($_POST['jeton_csrf'] ?? null)) {
                $controleurErreur->afficher('Requête refusée.', 403);
                break;
            }

            deconnecter();
            break;

        case 'demandes-amis':
            $controleurAmi->demandes();
            break;

        case 'ami-ajouter':
            $controleurAmi->ajouter($_POST);
            break;

        case 'accepter-ami':
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null) {
                $controleurErreur->afficher('Identifiant invalide.', 400);
                break;
            }

            $controleurAmi->accepter($id);
            break;

        case 'confirmer-suppression-ami':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null) {
                $controleurErreur->afficher('Identifiant invalide.', 400);
                break;
            }

            $controleurAmi->confirmerSuppression($id);
            break;

        case 'supprimer-ami':
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if ($id === false || $id === null) {
                $controleurErreur->afficher('Identifiant invalide.', 400);
                break;
            }

            $controleurAmi->supprimer($id);
            break;

        default:
            $controleurErreur->afficher('Page introuvable.', 404);
    }
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    $controleurErreur->afficher('Une erreur empêche le traitement de la demande.', 500);
}
