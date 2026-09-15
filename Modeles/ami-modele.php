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
