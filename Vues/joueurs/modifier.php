<p><a href="joueur/<?= (int) $joueur['user_id'] ?>">Retour au profil</a></p>

<h1>Modifier le profil</h1>

<?php if ($erreurs !== []): ?>
    <ul role="alert">
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form action="joueur-enregistrer" method="post">
    <input type="hidden" name="jeton_csrf"
           value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="id" value="<?= (int) $joueur['user_id'] ?>">

    <label for="username">Nom d'utilisateur</label>
    <input id="username" name="username" maxlength="50"
           value="<?= htmlspecialchars($valeurs['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
           autocomplete="username" required>

    <label for="email">Courriel</label>
    <input id="email" name="email" type="email" maxlength="100"
           value="<?= htmlspecialchars($valeurs['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
           autocomplete="email" required>

    <button type="submit">Enregistrer</button>
</form>
