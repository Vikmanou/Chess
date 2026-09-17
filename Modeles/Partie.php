<?php

declare(strict_types=1);

require_once __DIR__ . '/Modele.php';

class Partie extends Modele
{
    public function obtenirPourJoueur(int $joueurId): array
    {
        return $this->executer(
            'SELECT j.game_id, j.started_at, j.ended_at,
                    n.username AS joueur_noir,
                    b.username AS joueur_blanc
             FROM jeux j
             JOIN joueurs n ON n.user_id = j.joueur_noir_id
             JOIN joueurs b ON b.user_id = j.joueur_blanc_id
             WHERE j.joueur_noir_id = :id1 OR j.joueur_blanc_id = :id2
             ORDER BY j.started_at DESC',
            ['id1' => $joueurId, 'id2' => $joueurId]
        )->fetchAll();
    }
}
