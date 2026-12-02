<?php
$szerelok = [];
$hiba = '';

try {
   $dbh = adatbazisKapcsolat();
$dbh->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$lekerdezes = $dbh->query(
        'SELECT az, nev, kezdev FROM szerelo ORDER BY az'
    );

    $szerelok = $lekerdezes->fetchAll();
} catch (PDOException $e) {
    $hiba = 'A szerelők adatait most nem sikerült betölteni.';
    error_log($e->getMessage());
} 