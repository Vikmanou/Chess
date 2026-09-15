<?php

declare(strict_types=1);

function afficherFormulaireAmi(
    PDO $pdo,
    int $joueurId,
    array $erreurs = [],
    array $valeurs = []
): void {
    $joueur = obtenirJoueur($pdo, $joueurId);

    if ($joueur === null) {
        afficherErreur('Joueur introuvable.', 404);
        return;
    }

    $titrePage = 'Ajouter un ami';
    require __DIR__ . '/../Vues/amis/ajouter.php';
}

function ajouterAmiAction(PDO $pdo): void
{
    $joueurId = filter_input(INPUT_POST, 'joueur_id', FILTER_VALIDATE_INT);
    $nomDemandeur = trim((string) ($_POST['demandeur'] ?? ''));
    $erreurs = [];

    if ($joueurId === false || $joueurId === null) {
        afficherErreur('Identifiant invalide.', 400);
        return;
    }

    if (obtenirJoueur($pdo, $joueurId) === null) {
        afficherErreur('Joueur introuvable.', 404);
        return;
    }

    if (mb_strlen($nomDemandeur) < 2 || mb_strlen($nomDemandeur) > 50) {
        $erreurs['demandeur'] = 'Le nom doit contenir de 2 à 50 caractères.';
    }

    $demandeur = null;
    if ($erreurs === []) {
        $demandeur = obtenirJoueurParNom($pdo, $nomDemandeur);

        if ($demandeur === null) {
            $erreurs['demandeur'] = 'Aucun joueur trouvé avec ce nom.';
        } elseif ($demandeur['user_id'] === $joueurId) {
            $erreurs['demandeur'] = 'Vous ne pouvez pas vous ajouter vous-même.';
        } elseif (demandeExiste($pdo, $demandeur['user_id'], $joueurId)) {
            $erreurs['demandeur'] = 'Une demande existe déjà entre ces deux joueurs.';
        }
    }

    if ($erreurs !== []) {
        afficherFormulaireAmi($pdo, $joueurId, $erreurs, [
            'demandeur' => $nomDemandeur,
        ]);
        return;
    }

    ajouterAmi($pdo, $demandeur['user_id'], $joueurId);
    header('Location: index.php?action=joueur&id=' . $joueurId);
    exit;
}
