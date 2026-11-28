<?php if (!empty($hibak)): ?>
    <h2>Az üzenet nem lett elküldve</h2>
    <div class="hibak" role="alert">
        <?php foreach ($hibak as $hiba): ?>
            <p><?= htmlspecialchars($hiba, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endforeach; ?>
    </div>
    <p><a href="kapcsolat">Vissza az űrlaphoz</a></p>
<?php else: ?>
    <h2>Köszönjük, üzenetét elmentettük!</h2>
    <div class="siker" role="status">
        <p>Küldő: <strong><?= htmlspecialchars($kuldo, ENT_QUOTES, 'UTF-8') ?></strong></p>
        <p>Név: <strong><?= htmlspecialchars($nev, ENT_QUOTES, 'UTF-8') ?></strong></p>
        <p>E-mail: <strong><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></strong></p>
        <p>Üzenet:<br><?= nl2br(htmlspecialchars($uzenet, ENT_QUOTES, 'UTF-8')) ?></p>
    </div>
    <p><a href=".">Vissza a főoldalra</a></p>
<?php endif; ?>
