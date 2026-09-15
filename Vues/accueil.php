<?php ob_start(); ?>

<h1>Échecs et bots</h1>
<p>Ce projet vise à permettre à des personnes de jouer aux échecs contre l'ordinateur. Ce qui fait ce projet intéressant
    est sa capacité à calculer le ELO d'un joueur selon ses performances sans avoir à jouer contre une personne réelle.
</p>
<p>Auteur : Viken Manoukian — PHP <?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8') ?></p>
<a href="index.php?action=jouer" class="play-button">Jouer</a>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/template.php';
