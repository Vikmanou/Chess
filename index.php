<?php
$auteur = "Viken Manoukian";
$nomProjet = "Projet PHP";
$versionPhp = PHP_VERSION;
?>

<h1><?php echo htmlspecialchars($nomProjet); ?></h1>

<?php echo "VERSION: " . htmlspecialchars($versionPhp); ?>

<p> <?php echo htmlspecialchars($nomProjet); ?> a été réalisé par <?php echo htmlspecialchars($auteur); ?>.</p>

<p>Ce projet vise à permettre à des personnes de jouer aux échecs contre l'ordinateur. Ce qui fait ce projet intéressant est sa capacité à calculer le ELO d'un joueur selon ses performances sans avoir a jouer contre une person réelle.</p>

<a href="Vues/login.php">Login</a>
<a href="Vues/leaderboard.php">Leaderboard</a>
<a href="Vues/profile.php">Profile</a>