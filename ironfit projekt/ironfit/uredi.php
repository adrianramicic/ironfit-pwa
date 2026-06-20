<?php

require_once "konekcija.php";

$id = intval($_GET['id'] ?? $_POST['id'] ?? 0);

if ($id == 0) {
    header("Location: administrator.php");
    exit();
}

if (isset($_POST['submit'])) {

    $naslov     = $_POST['naslov'];
    $kategorija = $_POST['kategorija'];
    $sazetak    = $_POST['sazetak'];
    $tekst      = $_POST['tekst'];
    $prikazi    = isset($_POST['prikazi']) ? 1 : 0;
    $nova_slika = $_POST['stara_slika'];

    if (isset($_FILES['slika']) && $_FILES['slika']['error'] == 0) {
        $dozvoljeni_tipovi = array('image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp');
        if (in_array($_FILES['slika']['type'], $dozvoljeni_tipovi)) {
            $originalni_naziv = basename($_FILES['slika']['name']);
            $novi_naziv = time() . '_' . $originalni_naziv;
            $putanja = "slike/" . $novi_naziv;
            if (move_uploaded_file($_FILES['slika']['tmp_name'], $putanja)) {
                $nova_slika = $putanja;
            }
        }
    }

    // prepared statement
    $stmt = mysqli_prepare($veza, "UPDATE recepti SET naslov = ?, kategorija = ?, sazetak = ?, tekst = ?, slika = ?, prikazi = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "sssssii", $naslov, $kategorija, $sazetak, $tekst, $nova_slika, $prikazi, $id);
    mysqli_stmt_execute($stmt);

    header("Location: administrator.php?poruka=ureden");
    exit();
}

// dohvati recept - prepared statement
$stmt = mysqli_prepare($veza, "SELECT * FROM recepti WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$rezultat = mysqli_stmt_get_result($stmt);
$recept   = mysqli_fetch_assoc($rezultat);

if (!$recept) {
    header("Location: administrator.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uredi recept - Ironfit.hr</title>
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

    <div id="forma-wrap">

        <h2>Uredi recept</h2>
        <p class="forma-opis">Uređuješ: <strong><?php echo htmlspecialchars($recept['naslov']); ?></strong></p>

        <form name="forma_uredi" action="uredi.php" method="POST" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?php echo $recept['id']; ?>">
            <input type="hidden" name="stara_slika" value="<?php echo htmlspecialchars($recept['slika']); ?>">

            <div class="forma-grupa">
                <label for="naslov">Naslov recepta</label>
                <input type="text" name="naslov" id="naslov" value="<?php echo htmlspecialchars($recept['naslov']); ?>">
            </div>

            <div class="forma-red">
                <div class="forma-grupa">
                    <label for="kategorija">Kategorija</label>
                    <select name="kategorija" id="kategorija">
                        <option value="Doručak" <?php echo ($recept['kategorija'] == 'Doručak') ? 'selected' : ''; ?>>Doručak</option>
                        <option value="Ručak"   <?php echo ($recept['kategorija'] == 'Ručak')   ? 'selected' : ''; ?>>Ručak</option>
                        <option value="Večera"  <?php echo ($recept['kategorija'] == 'Večera')  ? 'selected' : ''; ?>>Večera</option>
                        <option value="Užina"   <?php echo ($recept['kategorija'] == 'Užina')   ? 'selected' : ''; ?>>Užina</option>
                    </select>
                </div>

                <div class="forma-grupa">
                    <label for="slika">Nova slika (ostavi prazno za zadržati staru)</label>
                    <input type="file" name="slika" id="slika" accept="image/*">
                    <?php if (!empty($recept['slika'])): ?>
                        <small style="color:#888; font-size:12px; margin-top:4px; display:block;">
                            Trenutna: <?php echo htmlspecialchars($recept['slika']); ?>
                        </small>
                    <?php endif; ?>
                </div>
            </div>

            <div class="forma-grupa">
                <label for="sazetak">Kratki sažetak</label>
                <textarea name="sazetak" id="sazetak"><?php echo htmlspecialchars($recept['sazetak']); ?></textarea>
            </div>

            <div class="forma-grupa">
                <label for="tekst">Tekst recepta</label>
                <textarea name="tekst" id="tekst" class="velika"><?php echo htmlspecialchars($recept['tekst']); ?></textarea>
            </div>

            <div class="forma-grupa-checkbox">
                <input type="checkbox" name="prikazi" id="prikazi" value="1"
                       <?php echo ($recept['prikazi'] == 1) ? 'checked' : ''; ?>>
                <label for="prikazi">Prikaži recept na stranici</label>
            </div>

            <button type="submit" name="submit" class="btn-submit">Spremi promjene</button>
            &nbsp;&nbsp;
            <a href="administrator.php" style="font-size:13px; color:#888; text-decoration:none;">Odustani</a>

        </form>

    </div>

    <div id="footer">
        <p>Ime Prezime &nbsp;&bull;&nbsp; <a href="mailto:ime.prezime@student.hr">ime.prezime@student.hr</a> &nbsp;&bull;&nbsp; &copy; 2024 Ironfit.hr</p>
    </div>

</body>
</html>
