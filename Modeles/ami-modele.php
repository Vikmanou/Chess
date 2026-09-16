<?php

declare(strict_types=1);

function obtenirAmis(PDO $pdo, int $joueurId): array
{
    $requete = $pdo->prepare(
        'SELECT a.idamis, a.joueur_id, a.ami_id, a.statut, a.date_demande,
                j.username AS demandeur, m.username AS destinataire
         FROM amis a
         JOIN joueurs j ON j.user_id = a.joueur_id
         JOIN joueurs m ON m.user_id = a.ami_id
         WHERE a.joueur_id = :id1 OR a.ami_id = :id2
         ORDER BY a.date_demande DESC'
    );
    $requete->execute(['id1' => $joueurId, 'id2' => $joueurId]);

    return $requete->fetchAll();
}

function obtenirDemandesRecues(PDO $pdo, int $joueurId): array
{
    $requete = $pdo->prepare(
        'SELECT a.idamis, a.joueur_id, a.ami_id, a.statut, a.date_demande,
                j.username AS demandeur
         FROM amis a
         JOIN joueurs j ON j.user_id = a.joueur_id
         WHERE a.ami_id = :id
         ORDER BY a.date_demande DESC'
    );
    $requete->execute(['id' => $joueurId]);

    return $requete->fetchAll();
}

function obtenirDemandesEnvoyees(PDO $pdo, int $joueurId): array
{
    $requete = $pdo->prepare(
        'SELECT a.idamis, a.joueur_id, a.ami_id, a.statut, a.date_demande,
                m.username AS destinataire
         FROM amis a
         JOIN joueurs m ON m.user_id = a.ami_id
         WHERE a.joueur_id = :id
         ORDER BY a.date_demande DESC'
    );
    $requete->execute(['id' => $joueurId]);

    return $requete->fetchAll();
}

function obtenirAmi(PDO $pdo, int $id): ?array
{
    $requete = $pdo->prepare(
        'SELECT a.idamis, a.joueur_id, a.ami_id, a.statut, a.date_demande,
                j.username AS demandeur, m.username AS destinataire
         FROM amis a
         JOIN joueurs j ON j.user_id = a.joueur_id
         JOIN joueurs m ON m.user_id = a.ami_id
         WHERE a.idamis = :id'
    );
    $requete->execute(['id' => $id]);

    $ami = $requete->fetch();

    return $ami ?: null;
}

function ajouterAmi(PDO $pdo, int $joueurId, int $amiId): int
{
    $requete = $pdo->prepare(
        'INSERT INTO amis (joueur_id, ami_id)
         VALUES (:joueur_id, :ami_id)'
    );
    $requete->execute([
        'joueur_id' => $joueurId,
        'ami_id' => $amiId,
    ]);

    return (int) $pdo->lastInsertId();
}

function demandeExiste(PDO $pdo, int $joueurId, int $amiId): bool
{
    $requete = $pdo->prepare(
        'SELECT COUNT(*) FROM amis
         WHERE (joueur_id = :j AND ami_id = :a)
            OR (joueur_id = :a2 AND ami_id = :j2)'
    );
    $requete->execute([
        'j' => $joueurId,
        'a' => $amiId,
        'a2' => $amiId,
        'j2' => $joueurId,
    ]);

    return (int) $requete->fetchColumn() > 0;
}

function accepterAmi(PDO $pdo, int $id): bool
{
    $requete = $pdo->prepare(
        "UPDATE amis SET statut = 'acceptee' WHERE idamis = :id"
    );
    $requete->execute(['id' => $id]);

    return $requete->rowCount() === 1;
}

function supprimerAmi(PDO $pdo, int $id): bool
{
    $requete = $pdo->prepare('DELETE FROM amis WHERE idamis = :id');
    $requete->execute(['id' => $id]);

    return $requete->rowCount() === 1;
}
