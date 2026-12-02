<?php

function adatbazisKapcsolat(): PDO
{
    $helyiBeallitas = [
        'host' => 'localhost',
        'adatbazis' => 'gyakorlat7',
        'felhasznalo' => 'root',
        'jelszo' => ''
    ];

    $privatFajl = __DIR__ . '/db.private.php';
    $beallitas = file_exists($privatFajl)
        ? require $privatFajl
        : $helyiBeallitas;

    $dsn = 'mysql:host=' . $beallitas['host']
         . ';dbname=' . $beallitas['adatbazis']
         . ';charset=utf8mb4';

    return new PDO(
        $dsn,
        $beallitas['felhasznalo'],
        $beallitas['jelszo'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}