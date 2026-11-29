<?php
include('./includes/config.inc.php');

// Az oldal neve a kérdőjel utáni első rész.
// Példa: crud-modosit&az=7 → crud-modosit
$oldal = explode('&', $_SERVER['QUERY_STRING'] ?? '', 2)[0];

if ($oldal !== '') {
    if (
        isset($oldalak[$oldal]) &&
        file_exists("./templates/pages/{$oldalak[$oldal]['fajl']}.tpl.php")
    ) {
        $keres = $oldalak[$oldal];
    } else {
        $keres = $hiba_oldal;
        http_response_code(404);
    }
} else {
    $keres = $oldalak['/'];
}

include('./templates/index.tpl.php');