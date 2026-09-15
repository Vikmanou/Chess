<?php ob_start(); ?>

<h1>Confirmer la suppression</h1>

<p>
    Voulez-vous retirer la relation entre
    <strong><?= htmlspecialchars($ami['demandeur'], ENT_QUOTES, 'UTF-8') ?></strong>
    et
    <strong><?= htmlspecialchars($ami['destinataire'], ENT_QUOTES, 'UTF-8') ?></strong> ?
</p>

<form action="index.php?action=supprimer-ami" method="post">
    <input type="hidden" name="jeton_csrf"
           value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="id" value="<?= (int) $ami['idamis'] ?>">
    <button type="submit">Confirmer la suppression</button>
    <a href="index.php?action=joueur&id=<?= (int) $ami['ami_id'] ?>">
        Annuler
    </a>
</form>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../template.php';
