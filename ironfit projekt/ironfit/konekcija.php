<?php

$server   = "localhost";
$korisnik = "root";
$lozinka  = "";
$baza     = "ironfit";

$veza = mysqli_connect($server, $korisnik, $lozinka, $baza);

if (!$veza) {
    die("Greška pri spajanju na bazu: " . mysqli_connect_error());
}

mysqli_set_charset($veza, "utf8");

?>
