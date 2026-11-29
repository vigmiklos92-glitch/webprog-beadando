<?php
$hibak = [];
$szerelo = null;
$torolheto = false;

if (!isset($_SESSION['login'])) {
    header('Location: belepes');
    exit;
}

if (empty($_SESSION['crud_token'])) {
    $_SESSION['crud_token'] = bin2hex(random_bytes(32));
}

$az = filter_var(
    $_GET['az'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($az === false || $az === null) {
    http_response_code(400);
    $hibak[] = 'Érvénytelen szerelőazonosító.';
    return;
}

try {
    $dbh = new PDO(
        'mysql:host=localhost;dbname=gyakorlat7;charset=utf8mb4',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    $utasitas = $dbh->prepare(
        'SELECT az, nev, kezdev FROM szerelo WHERE az = :az'
    );
    $utasitas->execute([':az' => $az]);
    $szerelo = $utasitas->fetch();

    if (!$szerelo) {
        http_response_code(404);
        $hibak[] = 'A keresett szerelő nem található.';
        return;
    }

    // Munkalaphoz kapcsolódó szerelőt nem törlünk.
    $utasitas = $dbh->prepare(
        'SELECT COUNT(*) FROM munkalap WHERE szereloaz = :az'
    );
    $utasitas->execute([':az' => $az]);

    if ((int) $utasitas->fetchColumn() > 0) {
        $hibak[] = 'Ez a szerelő nem törölhető, mert munkalap kapcsolódik hozzá.';
        return;
    }

    $torolheto = true;

    // Az oldal megnyitása még nem töröl adatot.
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = is_string($_POST['token'] ?? null)
            ? $_POST['token'] : '';

        if (!hash_equals($_SESSION['crud_token'], $token)) {
            $hibak[] = 'Érvénytelen űrlap. Frissítsd az oldalt!';
        }

        if (($_POST['megerosites'] ?? '') !== 'igen') {
            $hibak[] = 'A törlést meg kell erősíteni.';
        }

        if (empty($hibak)) {
            $utasitas = $dbh->prepare(
                'DELETE FROM szerelo WHERE az = :az'
            );
            $utasitas->execute([':az' => $az]);

            header('Location: crud', true, 303);
            exit;
        }
    }
} catch (PDOException $e) {
    $torolheto = false;

    if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
        $hibak[] = 'A szerelő nem törölhető, mert kapcsolódó adatai vannak.';
    } else {
        $hibak[] = 'Az adatok betöltése vagy a törlés nem sikerült.';
    }

    error_log($e->getMessage());
}