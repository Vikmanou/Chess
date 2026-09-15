<?php ob_start(); ?>

<?php $premierChampErreur = array_key_first($erreurs); ?>

<h1>Ajouter un ami</h1>
<p>Joueur : <?= htmlspecialchars($joueur['username'], ENT_QUOTES, 'UTF-8') ?></p>

<?php if ($erreurs !== []): ?>
    <div id="resume-erreurs" role="alert">
        <h2>Le formulaire contient des erreurs</h2>
        <ul>
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="index.php?action=ami-ajouter" method="post">
    <input type="hidden" name="jeton_csrf"
           value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="joueur_id" value="<?= (int) $joueur['user_id'] ?>">

    <p>
        <label for="demandeur">Votre nom d'utilisateur</label><br>
        <input id="demandeur" name="demandeur" required maxlength="50"
               <?= isset($erreurs['demandeur']) ? 'aria-invalid="true" aria-describedby="erreur-demandeur"' : '' ?>
               <?= $premierChampErreur === 'demandeur' ? 'autofocus' : '' ?>
               value="<?= htmlspecialchars($valeurs['demandeur'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <?php if (isset($erreurs['demandeur'])): ?>
            <span id="erreur-demandeur"><?= htmlspecialchars($erreurs['demandeur'], ENT_QUOTES, 'UTF-8') ?></span>
        <?php endif; ?>
    </p>

    <button type="submit">Envoyer la demande</button>
    <a href="index.php?action=joueur&id=<?= (int) $joueur['user_id'] ?>">Annuler</a>
</form>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../template.php';
