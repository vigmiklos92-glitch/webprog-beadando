<?php
if (!isset($_SESSION['login'])) {
    header('Location: belepes');
    exit;
}

$uzenetek = [];
$hiba = '';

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

    $lekerdezes = $dbh->query(
        'SELECT kuldes_ideje, kuldo, nev, email, uzenet
         FROM uzenetek
         ORDER BY kuldes_ideje DESC, id DESC'
    );

    $uzenetek = $lekerdezes->fetchAll();
} catch (PDOException $e) {
    $hiba = 'Az üzeneteket most nem sikerült betölteni.';
    error_log($e->getMessage());
}
