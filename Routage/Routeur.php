<?php

declare(strict_types=1);

class Routeur
{
    private $controleurAccueil;
    private $controleurJoueur;
    private $controleurPartie;
    private $controleurAmi;
    private $controleurUtilisateur;
    private $controleurErreur;

    public function __construct(
        ControleurAccueil $controleurAccueil,
        ControleurJoueur $controleurJoueur,
        ControleurPartie $controleurPartie,
        ControleurAmi $controleurAmi,
        ControleurUtilisateur $controleurUtilisateur,
        ControleurErreur $controleurErreur
    ) {
        $this->controleurAccueil = $controleurAccueil;
        $this->controleurJoueur = $controleurJoueur;
        $this->controleurPartie = $controleurPartie;
        $this->controleurAmi = $controleurAmi;
        $this->controleurUtilisateur = $controleurUtilisateur;
        $this->controleurErreur = $controleurErreur;
    }

    public function router(): void
    {
        $action = $_GET['action'] ?? 'accueil';

        switch ($action) {
            case 'accueil':
                $this->controleurAccueil->index();
                break;
            case 'recits':
                $this->controleurAccueil->recits();
                break;
            case 'leaderboard':
                $this->controleurJoueur->leaderboard();
                break;
            case 'joueur':
                $this->controleurJoueur->afficher($this->lireIdGet());
                break;
            case 'joueur-modifier':
                $this->controleurJoueur->formulaireModification($this->lireIdGet());
                break;
            case 'joueur-enregistrer':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurJoueur->enregistrerModification($_POST);
                break;
            case 'jouer':
                $this->controleurPartie->choisirDifficulte();
                break;
            case 'partie':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurPartie->jouer($_POST);
                break;
            case 'connexion':
                $this->controleurUtilisateur->connexion();
                break;
            case 'authentifier':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurUtilisateur->authentifier($_POST);
                break;
            case 'inscription':
                $donnees = [];
                $soumis = false;

                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                    $donnees = $_POST;
                    $soumis = true;
                } elseif ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                    throw new RuntimeException('Méthode non permise.', 405);
                }

                $this->controleurUtilisateur->inscription($donnees, $soumis);
                break;
            case 'deconnexion':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurUtilisateur->deconnecter();
                break;
            case 'demandes-amis':
                $this->controleurAmi->demandes();
                break;
            case 'ami-ajouter':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurAmi->ajouter($_POST);
                break;
            case 'accepter-ami':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurAmi->accepter($this->lireIdPost());
                break;
            case 'confirmer-suppression-ami':
                $this->controleurAmi->confirmerSuppression($this->lireIdGet());
                break;
            case 'supprimer-ami':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurAmi->supprimer($this->lireIdPost());
                break;
            default:
                $this->controleurErreur->afficher('Page introuvable.', 404);
        }
    }

    private function lireIdGet(): int
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null) {
            throw new InvalidArgumentException('Identifiant invalide.', 400);
        }

        return $id;
    }

    private function lireIdPost(): int
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null) {
            throw new InvalidArgumentException('Identifiant invalide.', 400);
        }

        return $id;
    }

    private function exigerEcriture($jeton): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            throw new RuntimeException('Méthode non permise.', 405);
        }

        if (!verifierJetonCsrf($jeton)) {
            throw new RuntimeException('Requête refusée.', 403);
        }
    }
}
