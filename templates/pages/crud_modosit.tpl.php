<h2>Szerelő adatainak módosítása</h2>

<?php if (!empty($hibak)): ?>
    <ul role="alert">
        <?php foreach ($hibak as $hiba): ?>
            <li><?= htmlspecialchars($hiba, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if (!empty($szerelo)): ?>
    <form method="post" action="crud-modosit?az=<?= (int) $az ?>">
        <input
            type="hidden"
            name="token"
            value="<?= htmlspecialchars(
                $_SESSION['crud_token'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
        >

        <p>
            <label for="nev">Szerelő neve:</label><br>
            <input
                type="text"
                id="nev"
                name="nev"
                maxlength="100"
                required
                value="<?= htmlspecialchars($nev, ENT_QUOTES, 'UTF-8') ?>"
            >
        </p>

        <p>
            <label for="kezdev">Munkakezdés éve:</label><br>
            <input
                type="number"
                id="kezdev"
                name="kezdev"
                min="1900"
                max="<?= (int) date('Y') ?>"
                required
                value="<?= htmlspecialchars($kezdev, ENT_QUOTES, 'UTF-8') ?>"
            >
        </p>

        <button type="submit">Módosítás mentése</button>
    </form>
<?php endif; ?>

<p><a href="crud">Vissza a szerelők listájához</a></p>