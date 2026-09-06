<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Échecs et bots</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php require __DIR__ . '/nav.php'; ?>
<main>
    <h1>Échecs et bots</h1>
    <p>Ce projet vise à permettre à des personnes de jouer aux échecs contre l'ordinateur. Ce qui fait ce projet intéressant est sa capacité à calculer le ELO d'un joueur selon ses performances sans avoir à jouer contre une personne réelle.</p>
    <p>Auteur : Viken Manoukian PHP <?php echo htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8'); ?></p>
    <a href="jouer-controleur.php" class="play-button">Jouer</a>
</main>
</body>
</html>