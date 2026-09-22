<?php

declare(strict_types=1);

class ControleurPartie
{
    private $vue;

    public function __construct(Vue $vue)
    {
        $this->vue = $vue;
    }

    public function choisirDifficulte(): void
    {
        $this->vue->afficher('parties/jouer', [], 'Jouer');
    }

    public function jouer(array $donnees): void
    {
        $eloBrut = (int) round(((int) ($donnees['elo_bot'] ?? 1200)) / 50) * 50;
        $eloBot = max(200, min(3200, $eloBrut));

        $this->vue->afficher('parties/partie', compact('eloBot'), 'Partie en cours');
    }
}
