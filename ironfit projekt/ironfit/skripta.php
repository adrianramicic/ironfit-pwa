<?php

require_once "konekcija.php";

$naslov     = $_POST['naslov'];
$kategorija = $_POST['kategorija'];
$sazetak    = $_POST['sazetak'];
$tekst      = $_POST['tekst'];
$prikazi    = isset($_POST['prikazi']) ? 1 : 0;

// obrada slike
$slika_naziv = "";

if (isset($_FILES['slika']) && $_FILES['slika']['error'] == 0) {
    $dozvoljeni_tipovi = array('image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp');
    if (in_array($_FILES['slika']['type'], $dozvoljeni_tipovi)) {
        $originalni_naziv = basename($_FILES['slika']['name']);
        $novi_naziv = time() . '_' . $originalni_naziv;
        $putanja = "slike/" . $novi_naziv;
        if (move_uploaded_file($_FILES['slika']['tmp_name'], $putanja)) {
            $slika_naziv = $putanja;
        }
    }
}

// spremanje u bazu - prepared statement
$stmt = mysqli_prepare($veza, "INSERT INTO recepti (naslov, kategorija, sazetak, tekst, slika, prikazi) VALUES (?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssssi", $naslov, $kategorija, $sazetak, $tekst, $slika_naziv, $prikazi);
$rezultat = mysqli_stmt_execute($stmt);

if ($rezultat) {
    $novi_id = mysqli_insert_id($veza);
    $uspjeh = true;
} else {
    $uspjeh = false;
}

$naslov_prikaz     = htmlspecialchars($naslov);
$kategorija_prikaz = htmlspecialchars($kategorija);
$sazetak_prikaz    = htmlspecialchars($sazetak);
$tekst_prikaz      = nl2br(htmlspecialchars($tekst));

?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $naslov_prikaz; ?> - Ironfit.hr</title>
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
            <li><a href="unos.html" class="aktivan">Dodaj recept</a></li>
            <li><a href="administrator.php">Administracija</a></li>
        </ul>
    </div>

    <div id="clanak-outer">

        <div id="clanak-main">

            <p class="breadcrumb">
                <a href="index.php">Početna</a>
                <span>&rsaquo;</span>
                <a href="kategorija.php?kat=<?php echo urlencode($kategorija_prikaz); ?>"><?php echo $kategorija_prikaz; ?></a>
                <span>&rsaquo;</span>
                <?php echo $naslov_prikaz; ?>
            </p>

            <?php if ($uspjeh): ?>
                <div class="poruka-ok">
                    Recept je uspješno spremljen u bazu podataka.
                    <?php if ($prikazi == 0): ?>
                        Recept nije vidljiv posjetiteljima jer opcija prikaza nije bila označena.
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="poruka-greska">Greška pri spremanju recepta.</div>
            <?php endif; ?>

            <span class="clanak-kategorija-oznaka"><?php echo $kategorija_prikaz; ?></span>
            <h1 class="clanak-naslov"><?php echo $naslov_prikaz; ?></h1>

            <?php if (!empty($sazetak)): ?>
                <p class="clanak-sazetak"><?php echo $sazetak_prikaz; ?></p>
            <?php endif; ?>

            <?php if (!empty($slika_naziv)): ?>
                <figure class="clanak-slika-wrap">
                    <img src="<?php echo htmlspecialchars($slika_naziv); ?>" alt="<?php echo $naslov_prikaz; ?>">
                    <figcaption><?php echo $naslov_prikaz; ?></figcaption>
                </figure>
            <?php endif; ?>

            <div class="clanak-tekst">
                <p><?php echo $tekst_prikaz; ?></p>
            </div>

        </div>

        <div id="clanak-sidebar">
            <div class="sidebar-blok">
                <p class="sidebar-blok-naslov">Podaci o receptu</p>
                <ul class="sidebar-info-lista">
                    <li><span>Kategorija</span> <strong><?php echo $kategorija_prikaz; ?></strong></li>
                    <li><span>Vidljiv</span> <strong><?php echo ($prikazi == 1) ? 'Da' : 'Ne'; ?></strong></li>
                    <li><span>Slika</span> <strong><?php echo !empty($slika_naziv) ? 'Učitana' : 'Bez slike'; ?></strong></li>
                    <li><span>Baza</span> <strong><?php echo $uspjeh ? 'Spremljeno' : 'Greška'; ?></strong></li>
                </ul>
            </div>
            <div class="sidebar-blok">
                <p class="sidebar-blok-naslov">Akcije</p>
                <ul class="sidebar-info-lista">
                    <?php if ($uspjeh): ?>
                    <li><a href="clanak.php?id=<?php echo $novi_id; ?>" style="color:#e8a000; text-decoration:none; font-size:13px;">Pogledaj recept &rarr;</a></li>
                    <?php endif; ?>
                    <li><a href="unos.html" style="color:#888; text-decoration:none; font-size:13px;">&larr; Dodaj još jedan</a></li>
                    <li><a href="index.php" style="color:#888; text-decoration:none; font-size:13px;">Povratak na početnu</a></li>
                </ul>
            </div>
        </div>

    </div>

    <div id="footer">
        <p>Ime Prezime &nbsp;&bull;&nbsp; <a href="mailto:ime.prezime@student.hr">ime.prezime@student.hr</a> &nbsp;&bull;&nbsp; &copy; 2024 Ironfit.hr</p>
    </div>

</body>
</html>
