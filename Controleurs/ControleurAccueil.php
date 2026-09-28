<?php

declare(strict_types=1);

class ControleurAccueil
{
    private $vue;

    public function __construct(Vue $vue)
    {
        $this->vue = $vue;
    }

    public function index(): void
    {
        $this->vue->afficher('accueil', [], 'Échecs et bots');
    }

    public function recits(): void
    {
        $recits = [
            "En tant qu'utilisateur, je veux pouvoir jouer aux échecs contre l'ordinateur pour m'améliorer sans avoir besoin d'un adversaire humain.",
            "En tant qu'utilisateur, je veux pouvoir créer un compte pour accumuler mon ELO et le conserver entre les sessions. (Complété)",
            "En tant qu'utilisateur, je veux pouvoir me connecter à mon compte pour retrouver mon ELO et mon historique de parties. (Complété)",
            "En tant qu'utilisateur, je veux pouvoir modifier mon profil pour corriger mon nom d'utilisateur et mon courriel sans créer un nouveau compte. (Complété)",
            "En tant qu'utilisateur, je veux pouvoir choisir la difficulté du bot pour m'entraîner à mon niveau et progresser graduellement.",
            "En tant qu'utilisateur, je veux que mon ELO soit calculé automatiquement après chaque partie pour avoir une mesure objective de mon niveau.",
            "En tant qu'utilisateur, je veux pouvoir voir le classement général des joueurs pour savoir où je me situe sur la plateforme.",
            "En tant qu'utilisateur, je veux pouvoir voir mon profil pour suivre mon évolution ELO et mes statistiques personnelles.",
            "En tant qu'utilisateur, je veux pouvoir voir le profil des autres utilisateurs pour consulter leur ELO et leurs statistiques.",
            "En tant qu'utilisateur, je veux pouvoir voir l'historique de mes parties pour analyser mes performances et identifier mes erreurs.",
        ];

        $this->vue->afficher('recits', compact('recits'), 'Récits');
    }
}
