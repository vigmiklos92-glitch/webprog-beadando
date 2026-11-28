<h2>Kapcsolat</h2>
<p>Kérdésed van? Írj nekünk az alábbi űrlapon!</p>

<form id="kapcsolat-urlap" action="kapcsolat-kuldes" method="post">
    <fieldset>
        <legend>Üzenet küldése</legend>
        <div class="mezo">
            <label for="nev">Név</label>
            <input type="text" id="nev" name="nev">
            <span class="hiba" id="nev-hiba"></span>
        </div>
        <div class="mezo">
            <label for="email">E-mail cím</label>
            <input type="text" id="email" name="email">
            <span class="hiba" id="email-hiba"></span>
        </div>
        <div class="mezo">
            <label for="uzenet">Üzenet</label>
            <textarea id="uzenet" name="uzenet" rows="6"></textarea>
            <span class="hiba" id="uzenet-hiba"></span>
        </div>
        <button type="submit">Küldés</button>
    </fieldset>
</form>

<script src="scripts/kapcsolat.js"></script>
