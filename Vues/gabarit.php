<?php $utilisateurCourant = utilisateurCourant(); ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></title>
</head>

<body>
    <nav>
        <a href="index.php">Accueil</a>
        <a href="index.php?action=leaderboard">Leaderboard</a>
        <a href="index.php?action=jouer">Jouer</a>
        <a href="index.php?action=recits">Récits</a>

        <?php if ($utilisateurCourant !== null): ?>
            <a href="index.php?action=demandes-amis">Demandes d'amis</a>
            <a href="index.php?action=joueur&id=<?= (int) $utilisateurCourant['id'] ?>">Mon profil</a>
            <span><?= htmlspecialchars($utilisateurCourant['nom'], ENT_QUOTES, 'UTF-8') ?></span>
            <form action="index.php?action=deconnexion" method="post">
                <input type="hidden" name="jeton_csrf"
                       value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit">Se déconnecter</button>
            </form>
        <?php else: ?>
            <a href="index.php?action=connexion">Connexion</a>
        <?php endif; ?>
    </nav>

    <main>
        <?= $contenu ?>
    </main>
</body>

</html>
