<p><a href="leaderboard">Retour au classement</a></p>

<h1><?= htmlspecialchars($joueur['username'], ENT_QUOTES, 'UTF-8') ?></h1>
<p>ELO : <strong><?= (int) $joueur['elo'] ?></strong></p>
<p>Membre depuis : <?= htmlspecialchars($joueur['date_creation'], ENT_QUOTES, 'UTF-8') ?></p>

<?php if ($estSonProfil): ?>
    <p>Courriel : <?= htmlspecialchars($joueur['email'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><a href="joueur-modifier/<?= (int) $joueur['user_id'] ?>">Modifier mon profil</a></p>
<?php endif; ?>

<section>
    <h2>Parties récentes</h2>

    <?php if ($parties === []): ?>
        <p>Aucune partie jouée.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Blanc</th>
                    <th>Noir</th>
                    <th>Début</th>
                    <th>Fin</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($parties as $partie): ?>
                <tr>
                    <td><?= htmlspecialchars($partie['joueur_blanc'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($partie['joueur_noir'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($partie['started_at'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($partie['ended_at'] ?? 'En cours', ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../amis/liste.php'; ?>
