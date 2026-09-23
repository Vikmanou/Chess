<?php

declare(strict_types=1);

require_once __DIR__ . '/Modele.php';

class Joueur extends Modele
{
    public function obtenirLeaderboard(int $limite = 10): array
    {
        return $this->executer(
            'SELECT user_id, username, elo
             FROM joueurs
             ORDER BY elo DESC
             LIMIT ' . $limite
        )->fetchAll();
    }

    public function obtenirParId(int $id): ?array
    {
        $joueur = $this->executer(
            'SELECT user_id, username, email, elo, date_creation
             FROM joueurs
             WHERE user_id = :id',
            ['id' => $id]
        )->fetch();

        return $joueur ?: null;
    }

    public function trouverParIdentifiant(string $identifiant): ?array
    {
        $joueur = $this->executer(
            'SELECT user_id, username, email, password
             FROM joueurs
             WHERE username = :identifiant',
            ['identifiant' => $identifiant]
        )->fetch();

        return $joueur ?: null;
    }
}
