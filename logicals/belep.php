<?php
if (isset($_POST['felhasznalo'], $_POST['jelszo'])) {
    try {
        $dbh = adatbazisKapcsolat();

        $sqlSelect = "SELECT id, csaladi_nev, uto_nev, jelszo
                      FROM felhasznalok
                      WHERE bejelentkezes = :bejelentkezes";
        $sth = $dbh->prepare($sqlSelect);
        $sth->execute([
            ':bejelentkezes' => $_POST['felhasznalo']
        ]);

        $row = $sth->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $taroltJelszo = $row['jelszo'];
            $ervenyes = password_verify($_POST['jelszo'], $taroltJelszo);

            // A korábban SHA-1 formában mentett fiókok kezelése.
            if (
                !$ervenyes
                && strlen($taroltJelszo) === 40
                && hash_equals($taroltJelszo, sha1($_POST['jelszo']))
            ) {
                $ervenyes = true;

                $frissites = $dbh->prepare(
                    "UPDATE felhasznalok
                     SET jelszo = :jelszo
                     WHERE id = :id"
                );
                $frissites->execute([
                    ':jelszo' => password_hash(
                        $_POST['jelszo'],
                        PASSWORD_DEFAULT
                    ),
                    ':id' => $row['id']
                ]);
            }

            if ($ervenyes) {
                session_regenerate_id(true);
                $_SESSION['csn'] = $row['csaladi_nev'];
                $_SESSION['un'] = $row['uto_nev'];
                $_SESSION['login'] = $_POST['felhasznalo'];
            } else {
                $row = false;
            }
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $errormessage = "A bejelentkezés most nem sikerült.";
        $row = false;
    }
} else {
    header("Location: .");
    exit;
}