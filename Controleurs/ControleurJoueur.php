<?php

declare(strict_types=1);

class ControleurJoueur
{
    private $joueurs;
    private $parties;
    private $amis;
    private $authentification;
    private $vue;
    private $erreurs;

    public function __construct(
        Joueur $joueurs,
        Partie $parties,
        Ami $amis,
        Authentification $authentification,
        Vue $vue,
        ControleurErreur $erreurs
    ) {
        $this->joueurs = $joueurs;
        $this->parties = $parties;
        $this->amis = $amis;
        $this->authentification = $authentification;
        $this->vue = $vue;
        $this->erreurs = $erreurs;
    }

    public function leaderboard(): void
    {
        $this->vue->afficher(
            'joueurs/leaderboard',
            ['joueurs' => $this->joueurs->obtenirLeaderboard()],
            'Leaderboard'
        );
    }

    public function afficher(int $id): void
    {
        $joueur = $this->joueurs->obtenirParId($id);

        if ($joueur === null) {
            $this->erreurs->afficher('Joueur introuvable.', 404);
            return;
        }

        $utilisateur = $this->authentification->utilisateur();
        $peutAjouter = $utilisateur !== null
            && $utilisateur['id'] !== $id
            && !$this->amis->demandeExiste($utilisateur['id'], $id);

        $this->vue->afficher('joueurs/afficher', [
            'joueur' => $joueur,
            'parties' => $this->parties->obtenirPourJoueur($id),
            'amis' => $this->amis->obtenirPourJoueur($id),
            'utilisateur' => $utilisateur,
            'peutAjouter' => $peutAjouter,
        ], $joueur['username']);
    }
}
