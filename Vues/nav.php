<nav>
    <a href="../index.php">Accueil</a>
    <a href="../Controleurs/recits-controleur.php">Récits</a>
    <a href="../Controleurs/leaderboard-controleur.php">Leaderboard</a>
    <?php if ($estConnecte): ?>
        <a href="../Controleurs/profil-controleur.php">Mon profil</a>
        <a href="../Controleurs/logout-controleur.php">Déconnexion</a>
    <?php else: ?>
        <a href="../Controleurs/login-controleur.php">Connexion</a>
    <?php endif; ?>
</nav>