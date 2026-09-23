<?php

declare(strict_types=1);

require_once __DIR__ . '/Modele.php';

/**
 * Les joueurs sont aussi les comptes utilisateurs de l'application.
 */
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

    public function nomUtilise(string $username, ?int $saufId = null): bool
    {
        $requete = $this->executer(
            'SELECT COUNT(*) FROM joueurs
             WHERE username = :username AND (:sauf IS NULL OR user_id <> :sauf2)',
            ['username' => $username, 'sauf' => $saufId, 'sauf2' => $saufId]
        );

        return (int) $requete->fetchColumn() > 0;
    }

    public function courrielUtilise(string $email, ?int $saufId = null): bool
    {
        $requete = $this->executer(
            'SELECT COUNT(*) FROM joueurs
             WHERE email = :email AND (:sauf IS NULL OR user_id <> :sauf2)',
            ['email' => $email, 'sauf' => $saufId, 'sauf2' => $saufId]
        );

        return (int) $requete->fetchColumn() > 0;
    }

    public function creer(string $username, string $email, string $motDePasseHache): int
    {
        $this->executer(
            'INSERT INTO joueurs (username, email, password)
             VALUES (:username, :email, :password)',
            [
                'username' => $username,
                'email' => $email,
                'password' => $motDePasseHache,
            ]
        );

        return (int) $this->pdo->lastInsertId();
    }

    public function modifier(int $id, string $username, string $email): bool
    {
        $requete = $this->executer(
            'UPDATE joueurs
             SET username = :username, email = :email
             WHERE user_id = :id',
            [
                'username' => $username,
                'email' => $email,
                'id' => $id,
            ]
        );

        return $requete->rowCount() >= 0;
    }
}
