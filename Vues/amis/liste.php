<section>
    <h2>Amis</h2>

    <?php if ($utilisateur === null): ?>
        <p><a href="index.php?action=connexion">Connectez-vous pour ajouter un ami</a></p>
    <?php elseif ($peutAjouter): ?>
        <form action="index.php?action=ami-ajouter" method="post">
            <input type="hidden" name="jeton_csrf"
                   value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="joueur_id" value="<?= (int) $joueur['user_id'] ?>">
            <button type="submit">Ajouter un ami</button>
        </form>
    <?php endif; ?>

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
