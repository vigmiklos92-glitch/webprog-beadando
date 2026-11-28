<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kapcsolat');
    exit;
}

$hibak = [];

$nev = trim($_POST['nev'] ?? '');
$email = trim($_POST['email'] ?? '');
$uzenet = trim($_POST['uzenet'] ?? '');

if ($nev === '') {
    $hibak[] = 'A név megadása kötelező.';
} elseif (mb_strlen($nev, 'UTF-8') > 100) {
    $hibak[] = 'A név legfeljebb 100 karakter lehet.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $hibak[] = 'Adj meg egy érvényes e-mail címet.';
}

if (mb_strlen($uzenet, 'UTF-8') < 10) {
    $hibak[] = 'Az üzenet legalább 10 karakter legyen.';
}

if (isset($_SESSION['login'])) {
    $kuldo = $_SESSION['csn'] . ' ' . $_SESSION['un'] . ' (' . $_SESSION['login'] . ')';
} else {
    $kuldo = 'Vendég';
}

if (empty($hibak)) {
    try {
        $dbh = new PDO(
            'mysql:host=localhost;dbname=gyakorlat7;charset=utf8mb4',
            'root',
            '',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $utasitas = $dbh->prepare(
            'INSERT INTO uzenetek (nev, email, uzenet, kuldo)
             VALUES (:nev, :email, :uzenet, :kuldo)'
        );

        $utasitas->execute([
            ':nev' => $nev,
            ':email' => $email,
            ':uzenet' => $uzenet,
            ':kuldo' => $kuldo
        ]);
    } catch (PDOException $e) {
        $hibak[] = 'Az üzenet mentése nem sikerült. Próbáld újra később!';
        error_log($e->getMessage());
    }
}
