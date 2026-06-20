<?php

require_once "konekcija.php";

$kat = isset($_GET['kat']) ? $_GET['kat'] : '';

$dozvoljene = array("Doručak", "Ručak", "Večera", "Užina");

if (!in_array($kat, $dozvoljene)) {
    header("Location: index.php");
    exit();
}

// prepared statement
$stmt = mysqli_prepare($veza, "SELECT * FROM recepti WHERE kategorija = ? AND prikazi = 1 ORDER BY datum DESC");
mysqli_stmt_bind_param($stmt, "s", $kat);
mysqli_stmt_execute($stmt);
$rezultat = mysqli_stmt_get_result($stmt);
$broj     = mysqli_num_rows($rezultat);

?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($kat); ?> - Ironfit.hr</title>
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
            <li><a href="kategorija.php?kat=Doručak" <?php echo ($kat == 'Doručak') ? 'class="aktivan"' : ''; ?>>Doručak</a></li>
            <li><a href="kategorija.php?kat=Ručak"   <?php echo ($kat == 'Ručak')   ? 'class="aktivan"' : ''; ?>>Ručak</a></li>
            <li><a href="kategorija.php?kat=Večera"  <?php echo ($kat == 'Večera')  ? 'class="aktivan"' : ''; ?>>Večera</a></li>
            <li><a href="kategorija.php?kat=Užina"   <?php echo ($kat == 'Užina')   ? 'class="aktivan"' : ''; ?>>Užina</a></li>
            <li><a href="unos.html">Dodaj recept</a></li>
            <li><a href="administrator.php">Administracija</a></li>
        </ul>
    </div>

    <div id="kat-wrapper">

        <div id="kat-naslov">
            <h1><?php echo htmlspecialchars($kat); ?></h1>
            <p>
                <?php echo $broj; ?> <?php echo ($broj == 1) ? 'recept' : 'recepta/recepata'; ?>
                u ovoj kategoriji
            </p>
        </div>

        <?php if ($broj > 0): ?>

        <div class="recepti-grid">
            <?php while ($recept = mysqli_fetch_assoc($rezultat)): ?>

            <div class="recept-kartica">
                <div class="kartica-slika-wrap">
                    <?php if (!empty($recept['slika'])): ?>
                        <img src="<?php echo htmlspecialchars($recept['slika']); ?>" alt="<?php echo htmlspecialchars($recept['naslov']); ?>">
                    <?php else: ?>
                        <img src="slike/placeholder.jpg" alt="Bez slike">
                    <?php endif; ?>
                    <span class="kartica-badge"><?php echo htmlspecialchars($recept['kategorija']); ?></span>
                </div>
                <div class="kartica-tijelo">
                    <h3>
                        <a href="clanak.php?id=<?php echo $recept['id']; ?>">
                            <?php echo htmlspecialchars($recept['naslov']); ?>
                        </a>
                    </h3>
                    <?php if (!empty($recept['sazetak'])): ?>
                        <p><?php echo htmlspecialchars($recept['sazetak']); ?></p>
                    <?php endif; ?>
                    <div class="kartica-meta">
                        <span><?php echo date('d.m.Y.', strtotime($recept['datum'])); ?></span>
                    </div>
                </div>
            </div>

            <?php endwhile; ?>
        </div>

        <?php else: ?>
        <div class="poruka-ok" style="text-align:center; padding:40px;">
            Nema recepata u kategoriji "<?php echo htmlspecialchars($kat); ?>".
            <a href="unos.html" style="color:#e8a000;">Dodaj recept &rarr;</a>
        </div>
        <?php endif; ?>

    </div>

    <div id="footer">
        <p>Adrian Ramičić &nbsp;&bull;&nbsp; <a href="mailto:aramicic@tvz.hr">aramicic@tvz.hr</a> &nbsp;&bull;&nbsp; &copy; 2026 Ironfit.hr</p>
    </div>

</body>
</html>
