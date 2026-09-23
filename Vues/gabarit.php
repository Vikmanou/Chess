<?php $baseUrl = urlBase(); ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="stylesheet" href="css/style.css">
    <title><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></title>
</head>

<body>
    <nav>
        <a href="accueil">Accueil</a>
        <a href="leaderboard">Leaderboard</a>
        <a href="jouer">Jouer</a>
        <a href="recits">Récits</a>

        <?php if ($utilisateurCourant !== null): ?>
            <a href="demandes-amis">Demandes d'amis</a>
            <a href="joueur/<?= (int) $utilisateurCourant['id'] ?>">Mon profil</a>
            <span><?= htmlspecialchars($utilisateurCourant['nom'], ENT_QUOTES, 'UTF-8') ?></span>
            <form action="deconnexion" method="post">
                <input type="hidden" name="jeton_csrf"
                       value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit">Se déconnecter</button>
            </form>
        <?php else: ?>
            <a href="connexion">Connexion</a>
            <a href="inscription">Créer un compte</a>
        <?php endif; ?>
    </nav>

    <main>
        <?= $contenu ?>
    </main>
</body>

</html>
