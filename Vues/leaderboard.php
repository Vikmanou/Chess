<?php ob_start(); ?>

<h1>Leaderboard</h1>

<?php if ($joueurs === []): ?>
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
                    <td><?= $rang + 1 ?></td>
                    <td>
                        <a href="index.php?action=joueur&id=<?= (int) $joueur['user_id'] ?>">
                            <?= htmlspecialchars($joueur['username'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </td>
                    <td><?= (int) $joueur['elo'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/template.php';
