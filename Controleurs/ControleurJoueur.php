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
            'estSonProfil' => $utilisateur !== null && $utilisateur['id'] === $id,
        ], $joueur['username']);
    }

    /**
     * Formulaire de modification du profil, prérempli avec les valeurs courantes.
     */
    public function formulaireModification(int $id, array $erreurs = [], array $valeurs = []): void
    {
        if (!$this->authentification->estConnecte()) {
            rediriger('connexion');
        }

        $joueur = $this->joueurs->obtenirParId($id);

        if ($joueur === null) {
            $this->erreurs->afficher('Joueur introuvable.', 404);
            return;
        }

        if ($valeurs === []) {
            $valeurs = [
                'username' => $joueur['username'],
                'email' => $joueur['email'],
            ];
        }

        $this->vue->afficher(
            'joueurs/modifier',
            compact('joueur', 'erreurs', 'valeurs'),
            'Modifier le profil'
        );
    }

    /**
     * Valide puis enregistre la modification du profil.
     */
    public function enregistrerModification(array $donnees): void
    {
        if (!$this->authentification->estConnecte()) {
            rediriger('connexion');
        }

        $id = filter_var($donnees['id'] ?? null, FILTER_VALIDATE_INT);

        if ($id === false || $id === null) {
            $this->erreurs->afficher('Identifiant invalide.', 400);
            return;
        }

        $joueur = $this->joueurs->obtenirParId($id);

        if ($joueur === null) {
            $this->erreurs->afficher('Joueur introuvable.', 404);
            return;
        }

        $username = trim((string) ($donnees['username'] ?? ''));
        $email = trim((string) ($donnees['email'] ?? ''));
        $erreurs = [];

        if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
            $erreurs[] = "Le nom d'utilisateur doit contenir de 3 à 50 caractères.";
        } elseif ($this->joueurs->nomUtilise($username, $id)) {
            $erreurs[] = "Ce nom d'utilisateur est déjà pris.";
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 100) {
            $erreurs[] = 'Le courriel doit être valide et contenir au plus 100 caractères.';
        } elseif ($this->joueurs->courrielUtilise($email, $id)) {
            $erreurs[] = 'Ce courriel est déjà utilisé.';
        }

        if ($erreurs !== []) {
            $this->formulaireModification($id, $erreurs, compact('username', 'email'));
            return;
        }

        $this->joueurs->modifier($id, $username, $email);

        $utilisateur = $this->authentification->utilisateur();
        if ($utilisateur !== null && $utilisateur['id'] === $id) {
            $this->authentification->connecter([
                'user_id' => $id,
                'username' => $username,
            ]);
        }

        rediriger('joueur/' . $id);
    }
}
