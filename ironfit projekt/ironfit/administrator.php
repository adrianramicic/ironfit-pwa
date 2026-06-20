<?php

session_start();
require_once "konekcija.php";

// odjava
if (isset($_GET['action']) && $_GET['action'] == 'odjava') {
    session_destroy();
    header("Location: administrator.php");
    exit();
}

// obrada login forme
$greska_login = "";

if (isset($_POST['action']) && $_POST['action'] == 'login') {

    $korisnicko_ime = $_POST['korisnicko_ime'];
    $lozinka        = $_POST['lozinka'];

    // prepared statement - zastita od SQL injection
    $stmt = mysqli_prepare($veza, "SELECT * FROM korisnik WHERE korisnicko_ime = ?");
    mysqli_stmt_bind_param($stmt, "s", $korisnicko_ime);
    mysqli_stmt_execute($stmt);
    $rezultat = mysqli_stmt_get_result($stmt);

    if ($red = mysqli_fetch_assoc($rezultat)) {
        // provjera lozinke
        if (password_verify($lozinka, $red['lozinka'])) {
            if ($red['razina'] == 1) {
                // administrator - postavi sesiju
                $_SESSION['prijavljen']      = true;
                $_SESSION['korisnicko_ime']  = $red['korisnicko_ime'];
                $_SESSION['ime']             = $red['ime'];
                $_SESSION['razina']          = $red['razina'];
                header("Location: administrator.php");
                exit();
            } else {
                $greska_login = "Korisničko ime <strong>" . htmlspecialchars($korisnicko_ime) . "</strong>, nemate dovoljna prava za pristup ovoj stranici.";
            }
        } else {
            $greska_login = "Pogrešno korisničko ime ili lozinka. Ako nemaš račun, <a href='registracija.php'>registriraj se ovdje</a>.";
        }
    } else {
        $greska_login = "Pogrešno korisničko ime ili lozinka. Ako nemaš račun, <a href='registracija.php'>registriraj se ovdje</a>.";
    }
}

// brisanje recepta - samo ako je prijavljen administrator
if (isset($_POST['action']) && $_POST['action'] == 'obrisi' && isset($_SESSION['prijavljen'])) {
    $id_obrisi = intval($_POST['id']);

    // prepared statement
    $stmt = mysqli_prepare($veza, "DELETE FROM recepti WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_obrisi);
    mysqli_stmt_execute($stmt);

    header("Location: administrator.php?poruka=obrisan");
    exit();
}

$poruka = isset($_GET['poruka']) ? $_GET['poruka'] : '';

// dohvati sve recepte ako je prijavljen
if (isset($_SESSION['prijavljen'])) {
    $upit     = "SELECT * FROM recepti ORDER BY datum DESC";
    $rezultat = mysqli_query($veza, $upit);
    $broj     = mysqli_num_rows($rezultat);
}

?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administracija - Ironfit.hr</title>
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
            <li><a href="administrator.php" class="aktivan">Administracija</a></li>
        </ul>
    </div>

    <?php if (!isset($_SESSION['prijavljen'])): ?>

    <!-- LOGIN FORMA -->
    <div id="login-wrap">

        <h2>Prijava</h2>
        <p>Unesi korisničko ime i lozinku za pristup administraciji.</p>

        <?php if (!empty($greska_login)): ?>
            <div class="poruka-greska"><?php echo $greska_login; ?></div>
        <?php endif; ?>

        <form name="forma_login" action="administrator.php" method="POST">
            <input type="hidden" name="action" value="login">

            <div class="forma-grupa">
                <label for="korisnicko_ime">Korisničko ime</label>
                <input type="text" name="korisnicko_ime" id="korisnicko_ime" autocomplete="off">
            </div>

            <div class="forma-grupa">
                <label for="lozinka">Lozinka</label>
                <input type="password" name="lozinka" id="lozinka">
            </div>

            <button type="submit" class="btn-submit">Prijavi se</button>

        </form>

        <p class="login-link">Nemaš račun? <a href="registracija.php">Registriraj se</a></p>

    </div>

    <?php else: ?>

    <!-- ADMIN PANEL -->
    <div id="admin-wrap">

        <h2>Administracija recepata</h2>
        <p class="admin-opis">
            Prijavljeni kao: <strong><?php echo htmlspecialchars($_SESSION['ime']); ?></strong>
            &nbsp;&bull;&nbsp;
            <a href="administrator.php?action=odjava" style="color:#e8a000; font-size:13px;">Odjava</a>
            &nbsp;&bull;&nbsp;
            Ukupno recepata: <strong><?php echo $broj; ?></strong>
        </p>

        <?php if ($poruka == 'obrisan'): ?>
            <div class="poruka-ok">Recept je uspješno obrisan.</div>
        <?php endif; ?>
        <?php if ($poruka == 'ureden'): ?>
            <div class="poruka-ok">Recept je uspješno uređen.</div>
        <?php endif; ?>

        <?php if ($broj > 0): ?>

        <table class="admin-tablica">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Naslov</th>
                    <th>Kategorija</th>
                    <th>Datum</th>
                    <th>Vidljiv</th>
                    <th>Akcije</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($recept = mysqli_fetch_assoc($rezultat)): ?>
                <tr>
                    <td><?php echo $recept['id']; ?></td>
                    <td>
                        <a href="clanak.php?id=<?php echo $recept['id']; ?>"
                           style="color:#222; text-decoration:none;" target="_blank">
                            <?php echo htmlspecialchars($recept['naslov']); ?>
                        </a>
                    </td>
                    <td>
                        <span class="badge-kategorija">
                            <?php echo htmlspecialchars($recept['kategorija']); ?>
                        </span>
                    </td>
                    <td><?php echo date('d.m.Y.', strtotime($recept['datum'])); ?></td>
                    <td><?php echo ($recept['prikazi'] == 1) ? 'Da' : '<span style="color:#cc0000;">Ne</span>'; ?></td>
                    <td>
                        <a href="uredi.php?id=<?php echo $recept['id']; ?>" class="btn-uredi">Uredi</a>

                        <form method="POST" action="administrator.php" style="display:inline;"
                              onsubmit="return confirm('Jesi li siguran da želiš obrisati ovaj recept?');">
                            <input type="hidden" name="action" value="obrisi">
                            <input type="hidden" name="id" value="<?php echo $recept['id']; ?>">
                            <button type="submit" class="btn-obrisi">Obriši</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <?php else: ?>
            <div class="poruka-ok" style="text-align:center; padding:30px;">
                Nema recepata. <a href="unos.html" style="color:#e8a000;">Dodaj prvi recept &rarr;</a>
            </div>
        <?php endif; ?>

    </div>

    <?php endif; ?>

    <div id="footer">
        <p>Ime Prezime &nbsp;&bull;&nbsp; <a href="mailto:ime.prezime@student.hr">ime.prezime@student.hr</a> &nbsp;&bull;&nbsp; &copy; 2024 Ironfit.hr</p>
    </div>

</body>
</html>
