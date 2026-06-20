<?php

require_once "konekcija.php";

$greska = "";
$uspjeh = "";

if (isset($_POST['submit'])) {

    $ime             = $_POST['ime'];
    $prezime         = $_POST['prezime'];
    $korisnicko_ime  = $_POST['korisnicko_ime'];
    $lozinka         = $_POST['lozinka'];
    $lozinka_potvrda = $_POST['lozinka_potvrda'];

    // provjera praznih polja
    if (empty($ime) || empty($prezime) || empty($korisnicko_ime) || empty($lozinka)) {
        $greska = "Sva polja su obavezna.";

    // provjera lozinki
    } elseif ($lozinka !== $lozinka_potvrda) {
        $greska = "Lozinke se ne podudaraju.";

    } else {

        // provjera postoji li vec korisnicko ime - prepared statement
        $stmt = mysqli_prepare($veza, "SELECT id FROM korisnik WHERE korisnicko_ime = ?");
        mysqli_stmt_bind_param($stmt, "s", $korisnicko_ime);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $greska = "Korisničko ime već postoji. Odaberi drugo.";
        } else {

            // hashiranje lozinke
            $lozinka_hash = password_hash($lozinka, PASSWORD_DEFAULT);

            // unos u bazu - prepared statement
            $stmt2 = mysqli_prepare($veza, "INSERT INTO korisnik (ime, prezime, korisnicko_ime, lozinka, razina) VALUES (?, ?, ?, ?, 0)");
            mysqli_stmt_bind_param($stmt2, "ssss", $ime, $prezime, $korisnicko_ime, $lozinka_hash);
            $rezultat = mysqli_stmt_execute($stmt2);

            if ($rezultat) {
                $uspjeh = "Registracija uspješna! Možeš se <a href='administrator.php'>prijaviti ovdje</a>.";
            } else {
                $greska = "Greška pri registraciji. Pokušaj ponovo.";
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registracija - Ironfit.hr</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div id="header">
        <h1>IRON<span>FIT</span>.hr</h1>
        <p class="header-tagline">sportska prehrana &amp; recepti</p>
    </div>

    <div id="nav">
        <ul>
            <li><a href="index.php">Početna</a></li>
            <li><a href="kategorija.php?kat=Doručak">Doručak</a></li>
            <li><a href="kategorija.php?kat=Ručak">Ručak</a></li>
            <li><a href="kategorija.php?kat=Večera">Večera</a></li>
            <li><a href="kategorija.php?kat=Užina">Užina</a></li>
            <li><a href="unos.html">Dodaj recept</a></li>
            <li><a href="administrator.php">Administracija</a></li>
        </ul>
    </div>

    <div id="login-wrap">

        <h2>Registracija</h2>
        <p>Kreiraj novi korisnički račun za pristup administraciji.</p>

        <?php if (!empty($greska)): ?>
            <div class="poruka-greska"><?php echo $greska; ?></div>
        <?php endif; ?>

        <?php if (!empty($uspjeh)): ?>
            <div class="poruka-ok"><?php echo $uspjeh; ?></div>
        <?php endif; ?>

        <?php if (empty($uspjeh)): ?>

        <form name="forma_registracija" action="registracija.php" method="POST">

            <div class="forma-grupa">
                <label for="ime">Ime</label>
                <input type="text" name="ime" id="ime"
                       value="<?php echo isset($_POST['ime']) ? htmlspecialchars($_POST['ime']) : ''; ?>">
            </div>

            <div class="forma-grupa">
                <label for="prezime">Prezime</label>
                <input type="text" name="prezime" id="prezime"
                       value="<?php echo isset($_POST['prezime']) ? htmlspecialchars($_POST['prezime']) : ''; ?>">
            </div>

            <div class="forma-grupa">
                <label for="korisnicko_ime">Korisničko ime</label>
                <input type="text" name="korisnicko_ime" id="korisnicko_ime"
                       value="<?php echo isset($_POST['korisnicko_ime']) ? htmlspecialchars($_POST['korisnicko_ime']) : ''; ?>">
            </div>

            <div class="forma-grupa">
                <label for="lozinka">Lozinka</label>
                <input type="password" name="lozinka" id="lozinka">
            </div>

            <div class="forma-grupa">
                <label for="lozinka_potvrda">Potvrda lozinke</label>
                <input type="password" name="lozinka_potvrda" id="lozinka_potvrda">
            </div>

            <button type="submit" name="submit" class="btn-submit">Registriraj se</button>

        </form>

        <p class="login-link">Već imaš račun? <a href="administrator.php">Prijavi se</a></p>

        <?php endif; ?>

    </div>

    <div id="footer">
        <p>Ime Prezime &nbsp;&bull;&nbsp; <a href="mailto:ime.prezime@student.hr">ime.prezime@student.hr</a> &nbsp;&bull;&nbsp; &copy; 2024 Ironfit.hr</p>
    </div>

</body>
</html>
