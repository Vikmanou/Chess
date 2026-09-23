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

        if ($joueur === null || !password_verify($motDePasse, $joueur['password'])) {
            $this->connexion('Identifiant ou mot de passe invalide.', $identifiant);
            return;
        }

        $this->authentification->connecter($joueur);
        rediriger('accueil');
    }

    /**
     * Affiche le formulaire d'inscription et, en POST, crée le compte.
     */
    public function inscription(array $donnees = [], bool $soumis = false): void
    {
        if ($this->authentification->estConnecte()) {
            rediriger('accueil');
        }

        $username = trim((string) ($donnees['username'] ?? ''));
        $email = trim((string) ($donnees['email'] ?? ''));
        $motDePasse = (string) ($donnees['mot_de_passe'] ?? '');
        $confirmation = (string) ($donnees['confirmation'] ?? '');
        $erreurs = [];

        if ($soumis) {
            if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
                $erreurs[] = "Le nom d'utilisateur doit contenir de 3 à 50 caractères.";
            } elseif ($this->joueurs->nomUtilise($username)) {
                $erreurs[] = "Ce nom d'utilisateur est déjà pris.";
            }

            if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 100) {
                $erreurs[] = 'Le courriel doit être valide et contenir au plus 100 caractères.';
            } elseif ($this->joueurs->courrielUtilise($email)) {
                $erreurs[] = 'Ce courriel est déjà utilisé.';
            }

            if (mb_strlen($motDePasse) < 8 || mb_strlen($motDePasse) > 72) {
                $erreurs[] = 'Le mot de passe doit contenir de 8 à 72 caractères.';
            }

            if ($motDePasse !== $confirmation) {
                $erreurs[] = 'Les deux mots de passe doivent être identiques.';
            }

            if ($erreurs === []) {
                $motDePasseHache = password_hash($motDePasse, PASSWORD_DEFAULT);

                if ($motDePasseHache === false) {
                    throw new RuntimeException('Impossible de hacher le mot de passe.');
                }

                $id = $this->joueurs->creer($username, $email, $motDePasseHache);
                $this->authentification->connecter([
                    'user_id' => $id,
                    'username' => $username,
                ]);

                rediriger('joueur/' . $id);
            }
        }

        $this->vue->afficher(
            'utilisateurs/inscription',
            [
                'erreurs' => $erreurs,
                'valeurs' => compact('username', 'email'),
            ],
            'Créer un compte'
        );
    }

    public function deconnecter(): void
    {
        $this->authentification->deconnecter();
        rediriger('accueil');
    }
}
