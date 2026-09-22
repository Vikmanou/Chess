<?php

declare(strict_types=1);

class ControleurAmi
{
    private $amis;
    private $joueurs;
    private $vue;
    private $erreurs;

    public function __construct(
        Ami $amis,
        Joueur $joueurs,
        Vue $vue,
        ControleurErreur $erreurs
    ) {
        $this->amis = $amis;
        $this->joueurs = $joueurs;
        $this->vue = $vue;
        $this->erreurs = $erreurs;
    }

    public function demandes(): void
    {
        $utilisateur = $this->exigerConnexion();

        $this->vue->afficher('amis/demandes', [
            'demandesRecues' => $this->amis->obtenirDemandesRecues($utilisateur['id']),
            'demandesEnvoyees' => $this->amis->obtenirDemandesEnvoyees($utilisateur['id']),
        ], "Demandes d'amis");
    }

    public function ajouter(array $donnees): void
    {
        $utilisateur = $this->exigerConnexion();
        $joueurId = filter_var($donnees['joueur_id'] ?? null, FILTER_VALIDATE_INT);

        if ($joueurId === false || $joueurId === null) {
            $this->erreurs->afficher('Identifiant invalide.', 400);
            return;
        }

        if ($this->joueurs->obtenirParId($joueurId) === null) {
            $this->erreurs->afficher('Joueur introuvable.', 404);
            return;
        }

        if ($utilisateur['id'] === $joueurId) {
            $this->erreurs->afficher('Vous ne pouvez pas vous ajouter vous-même.', 400);
            return;
        }

        if ($this->amis->demandeExiste($utilisateur['id'], $joueurId)) {
            $this->erreurs->afficher('Une demande existe déjà entre ces deux joueurs.', 400);
            return;
        }

        $this->amis->ajouter($utilisateur['id'], $joueurId);
        header('Location: index.php?action=joueur&id=' . $joueurId);
        exit;
    }

    public function accepter(int $id): void
    {
        $utilisateur = $this->exigerConnexion();
        $ami = $this->amis->obtenirParId($id);

        if ($ami === null) {
            $this->erreurs->afficher('Demande introuvable.', 404);
            return;
        }

        if ((int) $ami['ami_id'] !== $utilisateur['id']) {
            $this->erreurs->afficher('Requête refusée.', 403);
            return;
        }

        $this->amis->accepter($id);
        header('Location: index.php?action=demandes-amis');
        exit;
    }

    public function confirmerSuppression(int $id): void
    {
        $ami = $this->amis->obtenirParId($id);

        if ($ami === null) {
            $this->erreurs->afficher('Demande introuvable.', 404);
            return;
        }

        $this->vue->afficher('amis/confirmer-suppression', compact('ami'), 'Confirmer la suppression');
    }

    public function supprimer(int $id): void
    {
        $ami = $this->amis->obtenirParId($id);

        if ($ami === null) {
            $this->erreurs->afficher('Demande introuvable.', 404);
            return;
        }

        $this->amis->supprimer($id);
        header('Location: index.php?action=joueur&id=' . (int) $ami['ami_id']);
        exit;
    }

    private function exigerConnexion(): array
    {
        $utilisateur = utilisateurCourant();

        if ($utilisateur === null) {
            header('Location: index.php?action=connexion');
            exit;
        }

        return $utilisateur;
    }
}
