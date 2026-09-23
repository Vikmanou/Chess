<h1>Créer un compte</h1>

<?php if ($erreurs !== []): ?>
    <ul role="alert">
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form action="inscription" method="post">
    <input type="hidden" name="jeton_csrf"
           value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">

    <label for="username">Nom d'utilisateur</label>
    <input id="username" name="username" maxlength="50"
           value="<?= htmlspecialchars($valeurs['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
           autocomplete="username" required>

    <label for="email">Courriel</label>
    <input id="email" name="email" type="email" maxlength="100"
           value="<?= htmlspecialchars($valeurs['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
           autocomplete="email" required>

    <label for="mot_de_passe">Mot de passe</label>
    <input id="mot_de_passe" name="mot_de_passe" type="password"
           autocomplete="new-password" minlength="8" required>

    <label for="confirmation">Confirmation du mot de passe</label>
    <input id="confirmation" name="confirmation" type="password"
           autocomplete="new-password" minlength="8" required>

    <button type="submit">Créer le compte</button>
</form>

<p>Déjà un compte ? <a href="connexion">Se connecter</a></p>
