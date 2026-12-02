# Webprogramozás 1 – Vaszilij EDC

Háromfős egyetemi beadandó projekt a Vaszilij EDC témájában, a tanári PHP front-controller minta 7a feladatának 2. megoldására építve.

**Élő alkalmazás:** http://vigwebprog.nhely.hu/  
**Forráskód:** https://github.com/vigmiklos92-glitch/webprog-beadando  
**A feldolgozott oldal:** https://vaszilijedc.hu/

## Az alkalmazás funkciói

- Reszponzív megjelenés, HTML5 oldalváz és vízszintes menü.
- Regisztráció, bejelentkezés és kijelentkezés. A fejléc megjeleníti a bejelentkezett felhasználó nevét.
- Főoldal a választott téma bemutatásával.
- Képgaléria; új képet bejelentkezett felhasználó tölthet fel.
- Kapcsolatűrlap kliensoldali és szerveroldali ellenőrzéssel. A beküldött üzenet adatbázisba kerül.
- A bejelentkezett felhasználók az üzeneteket küldési idővel és a küldő nevével, a legújabbtól kezdve láthatják.
- Szerelők nyilvántartása adatbázisból: listázás, felvétel, módosítás és törlés.
s
## Technológiák

PHP, HTML5, CSS, JavaScript és MySQL/MariaDB. A helyi fejlesztés XAMPP-pal, az éles működés Nethely tárhelyen történik.

## Helyi indítás

1. Másold a projektet a `C:\xampp\htdocs\webprog-beadando` mappába.
2. Indítsd el az Apache és MySQL szolgáltatást a XAMPP-ban.
3. Importáld a projekthez tartozó SQL-állományokat phpMyAdminban, hogy a szükséges táblák rendelkezésre álljanak.
4. Állítsd be a helyi adatbázis-kapcsolatot az `includes/db.php` fájlban használt kapcsolatfüggvényhez.
5. Nyisd meg: http://localhost/webprog-beadando/

Az éles tárhely adatbázis-jelszavát tartalmazó `includes/db.private.php` fájl nincs a repositoryban. A hozzáférési adatokat a tanárnak beadott dokumentáció tartalmazza.

## Csoportmunka

A projektet háromfős csoport készítette. Az egyes fejlesztési lépések és közreműködők a GitHub commitjaiban és pull requestjeiben követhetők. A részletes feladatmegosztás a beadott dokumentációban szerepel.