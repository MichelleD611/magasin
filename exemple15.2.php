<?php
function connexobjet($base)
{
    $host = "localhost";
    $user = "root";
    $pass = "";

    $idcom = new mysqli($host, $user, $pass, $base);

    if ($idcom->connect_error) {
        echo "<script>alert('Connexion impossible : " . $idcom->connect_error . "')</script>";
        exit();
    }
    $idcom->set_charset("utf8");
    return $idcom;
}
?>