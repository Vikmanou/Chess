<?php ob_start(); ?>

<h1>Partie en cours</h1>
<p>ELO du bot: <strong><?= (int) $eloBot ?></strong></p>

<div class="echiquier">
    <p>Échiquier à implémenter.</p>
</div>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/template.php';
