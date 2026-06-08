<?php
require_once 'config.php';
mysqli_set_charset($conn, "utf8");


$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$contact = $_POST['contact'];
$login = $_POST['login'];
$password = $_POST['motdepasse'];
$confirm=$_POST['confirm_motdepasse'];
if($password !== $confirm) {
    header("Location:inscrire.html?erreur=mot_de_passe_different");
    exit();
}

$verif = "SELECT * FROM user WHERE login = '$login'";
$result_verif = mysqli_query($conn, $verif);

if (mysqli_num_rows($result_verif) > 0) {
    header("Location: inscrire.html?erreur=login_existe");
    exit();
}

$requete = "INSERT INTO user (nom, prenom, contact, login, Password) 
            VALUES ('$nom', '$prenom', '$contact', '$login', '$password')";

$result = mysqli_query($conn, $requete);

if ($result) {
    header("Location: inscrire.html?succes=1");
    exit();
} else {
    echo "Erreur : " . mysqli_error($conn);
}

mysqli_close($conn);
?>