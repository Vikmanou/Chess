<?php ob_start(); ?>

<h1>Demandes d'amis</h1>

<section>
    <h2>Demandes reçues</h2>

    <?php if ($demandesRecues === []): ?>
        <p>Aucune demande reçue.</p>
    <?php else: ?>
        <?php foreach ($demandesRecues as $relation): ?>
            <article>
                <p>
                    <a href="index.php?action=joueur&id=<?= (int) $relation['joueur_id'] ?>">
                        <strong><?= htmlspecialchars($relation['demandeur'], ENT_QUOTES, 'UTF-8') ?></strong>
                    </a>
                </p>
                <small>
                    <?= htmlspecialchars($relation['statut'], ENT_QUOTES, 'UTF-8') ?>,
                    <?= htmlspecialchars($relation['date_demande'], ENT_QUOTES, 'UTF-8') ?>
                </small>
                <?php if ($relation['statut'] === 'en_attente'): ?>
                    <form action="index.php?action=accepter-ami" method="post">
                        <input type="hidden" name="jeton_csrf"
                               value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="id" value="<?= (int) $relation['idamis'] ?>">
                        <button type="submit">Accepter</button>
                    </form>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<section>
    <h2>Demandes envoyées</h2>

    <?php if ($demandesEnvoyees === []): ?>
        <p>Aucune demande envoyée.</p>
    <?php else: ?>
        <?php foreach ($demandesEnvoyees as $relation): ?>
            <article>
                <p>
                    <a href="index.php?action=joueur&id=<?= (int) $relation['ami_id'] ?>">
                        <strong><?= htmlspecialchars($relation['destinataire'], ENT_QUOTES, 'UTF-8') ?></strong>
                    </a>
                </p>
                <small>
                    <?= htmlspecialchars($relation['statut'], ENT_QUOTES, 'UTF-8') ?>,
                    <?= htmlspecialchars($relation['date_demande'], ENT_QUOTES, 'UTF-8') ?>
                </small>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../template.php';
