<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Récits</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php require __DIR__ . '/nav.php'; ?>
<main>
    <h1>Récits utilisateur (user stories)</h1>
    <ul>
        <?php foreach ($recits as $recit): ?>
            <li><?php echo htmlspecialchars($recit, ENT_QUOTES, 'UTF-8'); ?></li>
        <?php endforeach; ?>
    </ul>
</main>
</body>
</html>