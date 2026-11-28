<div class="belepes-wrap">
    <form action="belep" method="post">
        <fieldset>
            <legend>Bejelentkezés</legend>
            <div class="mezo">
                <label for="b-felhasznalo">Felhasználói név</label>
                <input type="text" id="b-felhasznalo" name="felhasznalo" required>
            </div>
            <div class="mezo">
                <label for="b-jelszo">Jelszó</label>
                <input type="password" id="b-jelszo" name="jelszo" required>
            </div>
            <button type="submit">Belépés</button>
        </fieldset>
    </form>

    <form action="regisztral" method="post">
        <fieldset>
            <legend>Regisztráció</legend>
            <p>Regisztrálja magát, ha még nem felhasználó!</p>
            <div class="mezo">
                <label for="r-vezeteknev">Vezetéknév</label>
                <input type="text" id="r-vezeteknev" name="vezeteknev" required>
            </div>
            <div class="mezo">
                <label for="r-utonev">Utónév</label>
                <input type="text" id="r-utonev" name="utonev" required>
            </div>
            <div class="mezo">
                <label for="r-felhasznalo">Felhasználói név</label>
                <input type="text" id="r-felhasznalo" name="felhasznalo" required>
            </div>
            <div class="mezo">
                <label for="r-jelszo">Jelszó</label>
                <input type="password" id="r-jelszo" name="jelszo" required>
            </div>
            <button type="submit">Regisztráció</button>
        </fieldset>
    </form>
</div>
