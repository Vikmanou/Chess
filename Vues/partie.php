<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partie</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php require __DIR__ . '/nav.php'; ?>
<main>
    <h1>Partie en cours</h1>
    <p>ELO du bot: <strong><?php echo htmlspecialchars((string) $eloBot, ENT_QUOTES, 'UTF-8'); ?></strong></p>

    <div class="echiquier">
        <!-- TODO: -->
        <p>Echiquier</p>
    </div>
</main>
</body>
</html>