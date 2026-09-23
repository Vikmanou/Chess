<h1>Choisir la difficulté</h1>

<form method="post" action="index.php?action=partie">
    <input type="hidden" name="jeton_csrf"
           value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">

    <label for="elo_bot">
        ELO du bot: <strong id="elo-valeur">1200</strong>
    </label>
    <input type="range" id="elo_bot" name="elo_bot" min="200" max="3200" step="50" value="1200"
        oninput="document.getElementById('elo-valeur').textContent = this.value">
    <div class="elo-bornes">
        <span>200</span>
        <span>3200</span>
    </div>

    <button type="submit" class="play-button">Jouer</button>
</form>
