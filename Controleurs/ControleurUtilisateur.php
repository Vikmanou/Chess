<?php

declare(strict_types=1);

class ControleurUtilisateur
{
    private $joueurs;
    private $authentification;
    private $vue;

    public function __construct(
        Joueur $joueurs,
        Authentification $authentification,
        Vue $vue
    ) {
        $this->joueurs = $joueurs;
        $this->authentification = $authentification;
        $this->vue = $vue;
    }

    public function connexion(?string $erreur = null, string $identifiant = ''): void
    {
        if ($this->authentification->estConnecte()) {
            rediriger('accueil');
        }

        $this->vue->afficher(
            'utilisateurs/connexion',
            compact('erreur', 'identifiant'),
            'Connexion'
        );
    }

    public function authentifier(array $donnees): void
    {
        $identifiant = trim((string) ($donnees['identifiant'] ?? ''));
        $motDePasse = (string) ($donnees['mot_de_passe'] ?? '');
        $joueur = $this->joueurs->trouverParIdentifiant($identifiant);

        if ($joueur === null || $motDePasse !== $joueur['password']) {
            $this->connexion('Identifiant ou mot de passe invalide.', $identifiant);
            return;
        }

        $this->authentification->connecter($joueur);
        rediriger('accueil');
    }

    public function deconnecter(): void
    {
        $this->authentification->deconnecter();
        rediriger('accueil');
    }
}
