

Projekt iz kolegija Programiranje web aplikacija (2026)
Autor: Adrian Ramičić

Opis

Web aplikacija za prikaz i upravljanje receptima za sportsku prehranu, podijeljenim po kategorijama (Doručak, Ručak, Večera, Užina). Projekt uključuje sve faze: statički HTML/CSS, HTML formu s PHP obradom, dinamičke stranice povezane s MySQL bazom, te sustav prijave/registracije sa zaštitom administratorskog dijela.

Tehnologije

- HTML5 / CSS3
- PHP (mysqli, prepared statements)
- MySQL / MariaDB
- XAMPP (Apache + MySQL)

Kako pokrenuti projekt lokalno

1. Instaliraj [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP)
2. Pokreni Apache i MySQL u XAMPP Control Panelu
3. Kopiraj folder `ironfit/` u `htdocs` folder XAMPP instalacije
   (npr. `/opt/lampp/htdocs/ironfit/` na Linuxu ili `C:\xampp\htdocs\ironfit\` na Windowsu)
4. Otvori `http://localhost/phpmyadmin`
5. Klikni na tab **Import**, odaberi fajl `ironfit.sql` iz ovog repozitorija i klikni **Go**
   — ovo će kreirati bazu `ironfit` sa svim tablicama i postojećim podacima
6. Otvori `http://localhost/ironfit/index.php`

Struktura projekta

```
ironfit/
├── index.php           — naslovna stranica (dinamička, čita iz baze)
├── index.html           — statička verzija naslovne (Faza I)
├── clanak.php            — prikaz pojedinačnog recepta
├── kategorija.php        — prikaz recepata po kategoriji
├── unos.html              — forma za dodavanje novog recepta
├── skripta.php            — obrada forme i spremanje u bazu
├── administrator.php      — administracija (zaštićena loginom)
├── uredi.php               — uređivanje recepta
├── registracija.php        — registracija novog korisnika
├── konekcija.php            — spajanje na bazu
├── style.css                 — vanjski CSS
└── slike/                      — slike recepata
```

Pristup administraciji

Za testiranje administracije, registriraj se na `registracija.php`, a zatim u phpMyAdmin
ručno postavi `razina = 1` za svog korisnika u tablici `korisnik` kako bi dobio admin prava.

Sigurnost

Svi upiti prema bazi koriste **prepared statements** (mysqli_prepare) radi zaštite od
SQL injection napada. Lozinke korisnika su hashirane pomoću `password_hash()`.
