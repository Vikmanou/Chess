<section>
    <h2>Amis</h2>

    <p>
        <a href="index.php?action=ami-formulaire&id=<?= (int) $joueur['user_id'] ?>">
            Ajouter un ami
        </a>
    </p>

    <?php if ($amis === []): ?>
        <p>Aucun ami.</p>
    <?php else: ?>
        <?php foreach ($amis as $relation): ?>
            <article>
                <p>
                    <strong><?= htmlspecialchars($relation['demandeur'], ENT_QUOTES, 'UTF-8') ?></strong>
                    &rarr;
                    <strong><?= htmlspecialchars($relation['destinataire'], ENT_QUOTES, 'UTF-8') ?></strong>
                </p>
                <small>
                    <?= htmlspecialchars($relation['statut'], ENT_QUOTES, 'UTF-8') ?>,
                    <?= htmlspecialchars($relation['date_demande'], ENT_QUOTES, 'UTF-8') ?>
                </small>
                <p>
                    <a href="index.php?action=confirmer-suppression-ami&id=<?= (int) $relation['idamis'] ?>">
                        Retirer
                    </a>
                </p>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
