<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jouer</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php require __DIR__ . '/nav.php'; ?>
<main>
    <h1>Choisir la difficulté</h1>

    <form method="post" action="partie-controleur.php">
            <label for="elo_bot">
                ELO du bot: <strong id="elo-valeur">1200 ELO</strong>
            </label>
            <input
                type="range"
                id="elo_bot"
                name="elo_bot"
                min="200"
                max="3200"
                step="50"
                value="1200"
                oninput="document.getElementById('elo-valeur').textContent = this.value"
            >
            <div class="elo-bornes">
                <span>200</span>
                <span>3200</span>
            </div>
       
        <button type="submit" class="play-button">Jouer</button>
    </form>
</main>
</body>
</html>