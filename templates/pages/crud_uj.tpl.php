<h2>Új szerelő felvétele</h2>

<?php if (!empty($hibak)): ?>
    <div class="hibak" role="alert">
        <?php foreach ($hibak as $hiba): ?>
            <p><?= htmlspecialchars($hiba, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form action="crud-uj" method="post">
    <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['crud_token'], ENT_QUOTES, 'UTF-8') ?>">
    <fieldset>
        <legend>Szerelő adatai</legend>
        <div class="mezo">
            <label for="nev">Szerelő neve</label>
            <input type="text" id="nev" name="nev" value="<?= htmlspecialchars($nev, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="mezo">
            <label for="kezdev">Munkakezdés éve</label>
            <input type="text" id="kezdev" name="kezdev" inputmode="numeric" value="<?= htmlspecialchars($kezdev, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <button type="submit">Mentés</button>
    </fieldset>
</form>

<p><a href="crud">Vissza a szerelők listájához</a></p>
