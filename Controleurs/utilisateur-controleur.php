<?php

declare(strict_types=1);

function afficherConnexion(?string $erreur = null, string $identifiant = ''): void
{
    if (utilisateurCourant() !== null) {
        header('Location: index.php');
        exit;
    }

    $titrePage = 'Connexion';
    require __DIR__ . '/../Vues/utilisateurs/connexion.php';
}

function authentifier(PDO $pdo, array $donnees): void
{
    $identifiant = trim((string) ($donnees['identifiant'] ?? ''));
    $motDePasse = (string) ($donnees['mot_de_passe'] ?? '');
    $joueur = trouverParIdentifiant($pdo, $identifiant);

    if ($joueur === null || $motDePasse !== $joueur['password']) {
        afficherConnexion('Identifiant ou mot de passe invalide.', $identifiant);
        return;
    }

    connecterUtilisateur($joueur);
    header('Location: index.php');
    exit;
}

function deconnecter(): void
{
    deconnecterUtilisateur();
    header('Location: index.php');
    exit;
}
