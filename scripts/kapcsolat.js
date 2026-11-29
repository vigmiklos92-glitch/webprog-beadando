document.getElementById('kapcsolat-urlap').addEventListener('submit', function (e) {
    var nev = document.getElementById('nev').value.trim();
    var email = document.getElementById('email').value.trim();
    var uzenet = document.getElementById('uzenet').value.trim();

    var vanHiba = false;

    document.getElementById('nev-hiba').textContent = '';
    document.getElementById('email-hiba').textContent = '';
    document.getElementById('uzenet-hiba').textContent = '';

    if (nev === '') {
        document.getElementById('nev-hiba').textContent = 'A név megadása kötelező.';
        vanHiba = true;
    } else if (nev.length > 100) {
        document.getElementById('nev-hiba').textContent = 'A név legfeljebb 100 karakter lehet.';
        vanHiba = true;
    }

       if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        document.getElementById('email-hiba').textContent = 'Adj meg egy érvényes e-mail címet.';
        vanHiba = true;
    } else if (email.length > 100) {
        document.getElementById('email-hiba').textContent = 'Az e-mail cím legfeljebb 100 karakter lehet.';
        vanHiba = true;
    }

    if (uzenet.length < 10) {
        document.getElementById('uzenet-hiba').textContent = 'Az üzenet legalább 10 karakter legyen.';
        vanHiba = true;
    }

    if (vanHiba) {
        e.preventDefault();
    }
});
