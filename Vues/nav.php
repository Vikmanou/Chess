<?php $utilisateurCourant = utilisateurCourant(); ?>
<nav>
    <a href="index.php">Accueil</a>
    <a href="index.php?action=leaderboard">Leaderboard</a>
    <a href="index.php?action=jouer">Jouer</a>
    <a href="index.php?action=recits">Récits</a>

    <?php if ($utilisateurCourant !== null): ?>
        <a href="index.php?action=demandes-amis">Demandes d'amis</a>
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
