<?php

require_once "konekcija.php";

$id = intval($_GET['id']);

// prepared statement
$stmt = mysqli_prepare($veza, "SELECT * FROM recepti WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$rezultat = mysqli_stmt_get_result($stmt);
$recept   = mysqli_fetch_assoc($rezultat);

if (!$recept) {
    header("Location: index.php");
    exit();
}

// sidebar - prepared statement
$stmt2 = mysqli_prepare($veza, "SELECT id, naslov, slika FROM recepti WHERE kategorija = ? AND id != ? AND prikazi = 1 ORDER BY datum DESC LIMIT 3");
mysqli_stmt_bind_param($stmt2, "si", $recept['kategorija'], $id);
mysqli_stmt_execute($stmt2);
$rez_sidebar = mysqli_stmt_get_result($stmt2);

?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($recept['naslov']); ?> - Ironfit.hr</title>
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
            <li><a href="kategorija.php?kat=Doručak" <?php echo ($recept['kategorija'] == 'Doručak') ? 'class="aktivan"' : ''; ?>>Doručak</a></li>
            <li><a href="kategorija.php?kat=Ručak"   <?php echo ($recept['kategorija'] == 'Ručak')   ? 'class="aktivan"' : ''; ?>>Ručak</a></li>
            <li><a href="kategorija.php?kat=Večera"  <?php echo ($recept['kategorija'] == 'Večera')  ? 'class="aktivan"' : ''; ?>>Večera</a></li>
            <li><a href="kategorija.php?kat=Užina"   <?php echo ($recept['kategorija'] == 'Užina')   ? 'class="aktivan"' : ''; ?>>Užina</a></li>
            <li><a href="unos.html">Dodaj recept</a></li>
            <li><a href="administrator.php">Administracija</a></li>
        </ul>
    </div>

    <div id="clanak-outer">

        <div id="clanak-main">

            <p class="breadcrumb">
                <a href="index.php">Početna</a>
                <span>&rsaquo;</span>
                <a href="kategorija.php?kat=<?php echo urlencode($recept['kategorija']); ?>">
                    <?php echo htmlspecialchars($recept['kategorija']); ?>
                </a>
                <span>&rsaquo;</span>
                <?php echo htmlspecialchars($recept['naslov']); ?>
            </p>

            <?php if ($recept['prikazi'] == 0): ?>
                <div class="poruka-greska">Ovaj recept je arhiviran i nije vidljiv posjetiteljima.</div>
            <?php endif; ?>

            <span class="clanak-kategorija-oznaka"><?php echo htmlspecialchars($recept['kategorija']); ?></span>

            <h1 class="clanak-naslov"><?php echo htmlspecialchars($recept['naslov']); ?></h1>

            <?php if (!empty($recept['sazetak'])): ?>
                <p class="clanak-sazetak"><?php echo htmlspecialchars($recept['sazetak']); ?></p>
            <?php endif; ?>

            <?php if (!empty($recept['slika'])): ?>
                <figure class="clanak-slika-wrap">
                    <img src="<?php echo htmlspecialchars($recept['slika']); ?>" alt="<?php echo htmlspecialchars($recept['naslov']); ?>">
                    <figcaption><?php echo htmlspecialchars($recept['naslov']); ?></figcaption>
                </figure>
            <?php endif; ?>

            <div class="clanak-tekst">
                <p><?php echo nl2br(htmlspecialchars($recept['tekst'])); ?></p>
            </div>

        </div>

        <div id="clanak-sidebar">

            <div class="sidebar-blok">
                <p class="sidebar-blok-naslov">O receptu</p>
                <ul class="sidebar-info-lista">
                    <li><span>Kategorija</span> <strong><?php echo htmlspecialchars($recept['kategorija']); ?></strong></li>
                    <li><span>Datum</span> <strong><?php echo date('d.m.Y.', strtotime($recept['datum'])); ?></strong></li>
                    <li><span>Vidljiv</span> <strong><?php echo ($recept['prikazi'] == 1) ? 'Da' : 'Ne (arhiva)'; ?></strong></li>
                </ul>
            </div>

            <?php if (mysqli_num_rows($rez_sidebar) > 0): ?>
            <div class="sidebar-blok">
                <p class="sidebar-blok-naslov">Još iz kategorije</p>
                <?php while ($s = mysqli_fetch_assoc($rez_sidebar)): ?>
                <a href="clanak.php?id=<?php echo $s['id']; ?>" class="sidebar-recept">
                    <?php if (!empty($s['slika'])): ?>
                        <img src="<?php echo htmlspecialchars($s['slika']); ?>" alt="<?php echo htmlspecialchars($s['naslov']); ?>">
                    <?php else: ?>
                        <img src="slike/placeholder.jpg" alt="Bez slike">
                    <?php endif; ?>
                    <div class="sidebar-recept-info">
                        <h4><?php echo htmlspecialchars($s['naslov']); ?></h4>
                    </div>
                </a>
                <?php endwhile; ?>
            </div>
            <?php endif; ?>

        </div>

    </div>

    <div id="footer">
        <p>Ime Prezime &nbsp;&bull;&nbsp; <a href="mailto:ime.prezime@student.hr">ime.prezime@student.hr</a> &nbsp;&bull;&nbsp; &copy; 2024 Ironfit.hr</p>
    </div>

</body>
</html>
