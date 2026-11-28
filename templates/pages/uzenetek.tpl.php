<h2>Üzenetek</h2>

<?php if ($hiba !== ''): ?>
    <p><?= htmlspecialchars($hiba, ENT_QUOTES, 'UTF-8') ?></p>

<?php elseif (empty($uzenetek)): ?>
    <p>Még nincs üzenet.</p>

<?php else: ?>
    <table>
        <thead>
            <tr>
                <th scope="col">Küldés ideje</th>
                <th scope="col">Küldő</th>
                <th scope="col">Név</th>
                <th scope="col">E-mail</th>
                <th scope="col">Üzenet</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($uzenetek as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['kuldes_ideje'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($u['kuldo'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($u['nev'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= nl2br(htmlspecialchars($u['uzenet'], ENT_QUOTES, 'UTF-8')) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
