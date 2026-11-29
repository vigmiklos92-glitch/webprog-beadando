<?php
$hibak = [];
$nev = '';
$kezdev = '';
$szerelo = null;

if (!isset($_SESSION['login'])) {
    header('Location: belepes');
    exit;
}

if (empty($_SESSION['crud_token'])) {
    $_SESSION['crud_token'] = bin2hex(random_bytes(32));
}

// A módosítandó szerelő azonosítója a címben érkezik.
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

    // A jelenlegi adatok betöltése.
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

    $nev = $szerelo['nev'];
    $kezdev = (string) $szerelo['kezdev'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nev = is_string($_POST['nev'] ?? null)
            ? trim($_POST['nev']) : '';

        $kezdev = is_string($_POST['kezdev'] ?? null)
            ? trim($_POST['kezdev']) : '';

        $token = is_string($_POST['token'] ?? null)
            ? $_POST['token'] : '';

        if (!hash_equals($_SESSION['crud_token'], $token)) {
            $hibak[] = 'Érvénytelen űrlap. Frissítsd az oldalt!';
        }

        if ($nev === '' || mb_strlen($nev, 'UTF-8') > 100) {
            $hibak[] = 'A név megadása kötelező, legfeljebb 100 karakter lehet.';
        }

        if (
            !preg_match('/^[0-9]{4}$/', $kezdev)
            || (int) $kezdev < 1900
            || (int) $kezdev > (int) date('Y')
        ) {
            $hibak[] = 'A munkakezdés éve 1900 és az aktuális év közötti évszám legyen.';
        }

        if (empty($hibak)) {
            $utasitas = $dbh->prepare(
                'UPDATE szerelo
                 SET nev = :nev, kezdev = :kezdev
                 WHERE az = :az'
            );

            $utasitas->execute([
                ':nev' => $nev,
                ':kezdev' => (int) $kezdev,
                ':az' => $az
            ]);

            header('Location: crud', true, 303);
            exit;
        }
    }
} catch (PDOException $e) {
    $hibak[] = 'Az adatok betöltése vagy mentése nem sikerült.';
    error_log($e->getMessage());
}