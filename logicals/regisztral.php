<?php
if (
    isset($_POST['felhasznalo'], $_POST['jelszo'],
          $_POST['vezeteknev'], $_POST['utonev'])
) {
    try {
        $dbh = adatbazisKapcsolat();

        $sqlSelect = "SELECT id FROM felhasznalok
                      WHERE bejelentkezes = :bejelentkezes";
        $sth = $dbh->prepare($sqlSelect);
        $sth->execute([
            ':bejelentkezes' => $_POST['felhasznalo']
        ]);

        if ($sth->fetch(PDO::FETCH_ASSOC)) {
            $uzenet = "A felhasználói név már foglalt!";
            $ujra = true;
        } else {
            $sqlInsert = "INSERT INTO felhasznalok
                          (csaladi_nev, uto_nev, bejelentkezes, jelszo)
                          VALUES
                          (:csaladinev, :utonev, :bejelentkezes, :jelszo)";

            $stmt = $dbh->prepare($sqlInsert);
            $stmt->execute([
                ':csaladinev' => $_POST['vezeteknev'],
                ':utonev' => $_POST['utonev'],
                ':bejelentkezes' => $_POST['felhasznalo'],
                ':jelszo' => password_hash(
                    $_POST['jelszo'],
                    PASSWORD_DEFAULT
                )
            ]);

            if ($stmt->rowCount()) {
                $newid = $dbh->lastInsertId();
                $uzenet = "A regisztrációja sikeres.<br>Azonosítója: {$newid}";
                $ujra = false;
            } else {
                $uzenet = "A regisztráció nem sikerült.";
                $ujra = true;
            }
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $uzenet = "A regisztráció most nem sikerült.";
        $ujra = true;
    }
} else {
    header("Location: .");
    exit;
}