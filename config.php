<?php
// Change juste cette ligne : "local" ou "online"
$mode = "local";

if ($mode == "local") {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "magasin";
} else {
    $host = "sql305.infinityfree.com";
    $user = "if0_41955596";
    $pass = "dulcidev2007";
    $db   = "if0_41955596_magasin";
}

$conn = mysqli_connect($host, $user, $pass, $db);
mysqli_set_charset($conn, "utf8");

if (!$conn) {
    die("Connexion échouée : " . mysqli_connect_error());
}
?>