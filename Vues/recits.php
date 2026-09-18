<h1>Récits utilisateur (user stories)</h1>
<ul>
    <?php foreach ($recits as $recit): ?>
        <li><?= htmlspecialchars($recit, ENT_QUOTES, 'UTF-8') ?></li>
    <?php endforeach; ?>
</ul>
