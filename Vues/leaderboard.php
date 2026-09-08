<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php require __DIR__ . '/nav.php'; ?>
<main>
    <h1>Leaderboard</h1>

    <?php if ($erreur !== null): ?>
        <p class="erreur"><?php echo htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php elseif (empty($joueurs)): ?>
        <p>Aucun joueur.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Rang</th>
                    <th>Joueur</th>
                    <th>ELO</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($joueurs as $rang => $joueur): ?>
                <tr>
                    <td><?php echo $rang + 1; ?></td>
                    <td><?php echo htmlspecialchars($joueur['username'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string) $joueur['elo'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>
</body>
</html>