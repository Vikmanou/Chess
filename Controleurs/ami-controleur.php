<?php

declare(strict_types=1);

function afficherDemandesAmis(PDO $pdo): void
{
    $utilisateur = utilisateurCourant();

    if ($utilisateur === null) {
        header('Location: index.php?action=connexion');
        exit;
    }

    $demandesRecues = obtenirDemandesRecues($pdo, $utilisateur['id']);
    $demandesEnvoyees = obtenirDemandesEnvoyees($pdo, $utilisateur['id']);
    $titrePage = "Demandes d'amis";

    require __DIR__ . '/../Vues/amis/demandes.php';
}

function ajouterAmiAction(PDO $pdo): void
{
    $utilisateur = utilisateurCourant();

    if ($utilisateur === null) {
        header('Location: index.php?action=connexion');
        exit;
    }

    $joueurId = filter_input(INPUT_POST, 'joueur_id', FILTER_VALIDATE_INT);

    if ($joueurId === false || $joueurId === null) {
        afficherErreur('Identifiant invalide.', 400);
        return;
    }

    if (obtenirJoueur($pdo, $joueurId) === null) {
        afficherErreur('Joueur introuvable.', 404);
        return;
    }

    if ($utilisateur['id'] === $joueurId) {
        afficherErreur('Vous ne pouvez pas vous ajouter vous-même.', 400);
        return;
    }

    if (demandeExiste($pdo, $utilisateur['id'], $joueurId)) {
        afficherErreur('Une demande existe déjà entre ces deux joueurs.', 400);
        return;
    }

    ajouterAmi($pdo, $utilisateur['id'], $joueurId);
    header('Location: index.php?action=joueur&id=' . $joueurId);
    exit;
}

function accepterAmiAction(PDO $pdo, int $id): void
{
    $utilisateur = utilisateurCourant();

    if ($utilisateur === null) {
        header('Location: index.php?action=connexion');
        exit;
    }

    $ami = obtenirAmi($pdo, $id);

    if ($ami === null) {
        afficherErreur('Demande introuvable.', 404);
        return;
    }

    if ($ami['ami_id'] !== $utilisateur['id']) {
        afficherErreur('Requête refusée.', 403);
        return;
    }

    accepterAmi($pdo, $id);
    header('Location: index.php?action=demandes-amis');
    exit;
}

function confirmerSuppressionAmi(PDO $pdo, int $id): void
{
    $ami = obtenirAmi($pdo, $id);

    if ($ami === null) {
        afficherErreur('Demande introuvable.', 404);
        return;
    }

    $titrePage = 'Confirmer la suppression';
    require __DIR__ . '/../Vues/amis/confirmer-suppression.php';
}

function supprimerAmiAction(PDO $pdo, int $id): void
{
    $ami = obtenirAmi($pdo, $id);

    if ($ami === null) {
        afficherErreur('Demande introuvable.', 404);
        return;
    }

    supprimerAmi($pdo, $id);

    header('Location: index.php?action=joueur&id=' . $ami['ami_id']);
    exit;
}
