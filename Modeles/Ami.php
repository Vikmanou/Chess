<?php

declare(strict_types=1);

require_once __DIR__ . '/Modele.php';

class Ami extends Modele
{
    public function obtenirPourJoueur(int $joueurId): array
    {
        return $this->executer(
            'SELECT a.idamis, a.joueur_id, a.ami_id, a.statut, a.date_demande,
                    j.username AS demandeur, m.username AS destinataire
             FROM amis a
             JOIN joueurs j ON j.user_id = a.joueur_id
             JOIN joueurs m ON m.user_id = a.ami_id
             WHERE a.joueur_id = :id1 OR a.ami_id = :id2
             ORDER BY a.date_demande DESC',
            ['id1' => $joueurId, 'id2' => $joueurId]
        )->fetchAll();
    }

    public function obtenirDemandesRecues(int $joueurId): array
    {
        return $this->executer(
            'SELECT a.idamis, a.joueur_id, a.ami_id, a.statut, a.date_demande,
                    j.username AS demandeur
             FROM amis a
             JOIN joueurs j ON j.user_id = a.joueur_id
             WHERE a.ami_id = :id
             ORDER BY a.date_demande DESC',
            ['id' => $joueurId]
        )->fetchAll();
    }

    public function obtenirDemandesEnvoyees(int $joueurId): array
    {
        return $this->executer(
            'SELECT a.idamis, a.joueur_id, a.ami_id, a.statut, a.date_demande,
                    m.username AS destinataire
             FROM amis a
             JOIN joueurs m ON m.user_id = a.ami_id
             WHERE a.joueur_id = :id
             ORDER BY a.date_demande DESC',
            ['id' => $joueurId]
        )->fetchAll();
    }

    public function obtenirParId(int $id): ?array
    {
        $ami = $this->executer(
            'SELECT a.idamis, a.joueur_id, a.ami_id, a.statut, a.date_demande,
                    j.username AS demandeur, m.username AS destinataire
             FROM amis a
             JOIN joueurs j ON j.user_id = a.joueur_id
             JOIN joueurs m ON m.user_id = a.ami_id
             WHERE a.idamis = :id',
            ['id' => $id]
        )->fetch();

        return $ami ?: null;
    }

    public function ajouter(int $joueurId, int $amiId): int
    {
        $this->executer(
            'INSERT INTO amis (joueur_id, ami_id)
             VALUES (:joueur_id, :ami_id)',
            ['joueur_id' => $joueurId, 'ami_id' => $amiId]
        );

        return (int) $this->pdo->lastInsertId();
    }

    public function demandeExiste(int $joueurId, int $amiId): bool
    {
        $requete = $this->executer(
            'SELECT COUNT(*) FROM amis
             WHERE (joueur_id = :j AND ami_id = :a)
                OR (joueur_id = :a2 AND ami_id = :j2)',
            ['j' => $joueurId, 'a' => $amiId, 'a2' => $amiId, 'j2' => $joueurId]
        );

        return (int) $requete->fetchColumn() > 0;
    }

    public function accepter(int $id): bool
    {
        $requete = $this->executer(
            "UPDATE amis SET statut = 'acceptee' WHERE idamis = :id",
            ['id' => $id]
        );

        return $requete->rowCount() === 1;
    }

    public function supprimer(int $id): bool
    {
        $requete = $this->executer(
            'DELETE FROM amis WHERE idamis = :id',
            ['id' => $id]
        );

        return $requete->rowCount() === 1;
    }
}
