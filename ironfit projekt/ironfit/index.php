<?php

require_once "konekcija.php";

// hero - prepared statement
$stmt_hero = mysqli_prepare($veza, "SELECT * FROM recepti WHERE prikazi = 1 ORDER BY datum DESC LIMIT 1");
mysqli_stmt_execute($stmt_hero);
$rez_hero = mysqli_stmt_get_result($stmt_hero);
$hero     = mysqli_fetch_assoc($rez_hero);

// recepti po kategorijama - prepared statements
$kategorije = array("Doručak", "Ručak", "Večera", "Užina");
$recepti    = array();

foreach ($kategorije as $kat) {
    $stmt = mysqli_prepare($veza, "SELECT * FROM recepti WHERE kategorija = ? AND prikazi = 1 ORDER BY datum DESC LIMIT 3");
    mysqli_stmt_bind_param($stmt, "s", $kat);
    mysqli_stmt_execute($stmt);
    $rez = mysqli_stmt_get_result($stmt);
    $recepti[$kat] = array();
    while ($red = mysqli_fetch_assoc($rez)) {
        $recepti[$kat][] = $red;
    }
}

?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ironfit.hr - Sportska prehrana i recepti</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div id="header">
        <h1>IRON<span>FIT</span>.hr</h1>
        <p class="header-tagline">sportska prehrana &amp; recepti</p>
    </div>

    <div id="nav">
        <ul>
            <li><a href="index.php" class="aktivan">Početna</a></li>
            <li><a href="kategorija.php?kat=Doručak">Doručak</a></li>
            <li><a href="kategorija.php?kat=Ručak">Ručak</a></li>
            <li><a href="kategorija.php?kat=Večera">Večera</a></li>
            <li><a href="kategorija.php?kat=Užina">Užina</a></li>
            <li><a href="unos.html">Dodaj recept</a></li>
            <li><a href="administrator.php">Administracija</a></li>
        </ul>
    </div>

    <?php if ($hero): ?>
    <div id="hero">
        <?php if (!empty($hero['slika'])): ?>
            <img src="<?php echo htmlspecialchars($hero['slika']); ?>" alt="<?php echo htmlspecialchars($hero['naslov']); ?>">
        <?php endif; ?>
        <div id="hero-tekst">
            <span class="hero-oznaka">Najnoviji recept</span>
            <h2>
                <a href="clanak.php?id=<?php echo $hero['id']; ?>">
                    <?php echo htmlspecialchars($hero['naslov']); ?>
                </a>
            </h2>
            <?php if (!empty($hero['sazetak'])): ?>
                <p><?php echo htmlspecialchars($hero['sazetak']); ?></p>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <div id="wrapper">

        <?php foreach ($kategorije as $kat): ?>
            <?php if (count($recepti[$kat]) > 0): ?>

            <div class="kategorija-sekcija">
                <div class="kat-header">
                    <h2><?php echo htmlspecialchars($kat); ?></h2>
                    <a href="kategorija.php?kat=<?php echo urlencode($kat); ?>">Svi recepti &rarr;</a>
                </div>

                <div class="recepti-grid">
                    <?php foreach ($recepti[$kat] as $recept): ?>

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
                                <span><?php echo date('d.m.Y', strtotime($recept['datum'])); ?></span>
                            </div>
                        </div>
                    </div>

                    <?php endforeach; ?>
                </div>
            </div>

            <?php endif; ?>
        <?php endforeach; ?>

        <?php
        $ukupno = 0;
        foreach ($kategorije as $kat) { $ukupno += count($recepti[$kat]); }
        if ($ukupno == 0):
        ?>
        <div class="poruka-ok" style="text-align:center; padding:40px;">
            Još nema recepata. <a href="unos.html" style="color:#e8a000;">Dodaj prvi recept &rarr;</a>
        </div>
        <?php endif; ?>

    </div>

    <div id="footer">
        <p>Adrian Ramičić &nbsp;&bull;&nbsp; <a href="mailto:aramicic@tvz.hr">aramicic@tvz.hr</a> &nbsp;&bull;&nbsp; &copy; 2026 Ironfit.hr</p>
    </div>

</body>
</html>
