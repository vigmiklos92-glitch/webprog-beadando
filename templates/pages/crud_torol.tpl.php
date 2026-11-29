<h2>Szerelő törlése</h2>

<?php if (!empty($hibak)): ?>
    <ul role="alert">
        <?php foreach ($hibak as $hiba): ?>
            <li><?= htmlspecialchars($hiba, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if (!empty($szerelo) && $torolheto): ?>
    <p>Biztosan törölni szeretnéd ezt a szerelőt?</p>

    <p>
        <strong><?= htmlspecialchars(
            $szerelo['nev'],
            ENT_QUOTES,
            'UTF-8'
        ) ?></strong>
        – munkakezdés éve: <?= (int) $szerelo['kezdev'] ?>
    </p>

    <form method="post" action="crud-torol?az=<?= (int) $az ?>">
        <input
            type="hidden"
            name="token"
            value="<?= htmlspecialchars(
                $_SESSION['crud_token'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
        >

        <button type="submit" name="megerosites" value="igen">
            Igen, törlöm
        </button>
    </form>
<?php endif; ?>

<p><a href="crud">Vissza a szerelők listájához</a></p>