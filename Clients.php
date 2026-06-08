<!DOCTYPE html>
<html lang="fr">
<head>
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
<title>Lecture de la table Client</title>
<style type="text/css">
table {border-style:double;border-width: 3px;border-color: black;background-color: pink;}
</style>
</head>
<body>
<?php
include("exemple15.2.php");
$idcom = connexobjet("magasin");
ini_set('display_errors', 1);
error_reporting(E_ALL);
$requete = "SELECT * FROM client ORDER BY id_client";
$result = $idcom->query($requete);
if (!$result) {
    echo "Lecture impossible";
} else {
    $nbart = $result->num_rows;
    echo "<h3>Tous les informations de nos clients</h3>";
    echo "<h4>Il y a $nbart Client</h4>";
    echo "<table border=\"1\">";
    echo "<tr>
            <th>ID_client</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Age</th>
            <th>Adresse</th>
            <th>Ville</th>
            <th>E-Mail</th>
            <th>Numero de Tel</th>
          </tr>";
    while ($ligne = $result->fetch_array(MYSQLI_NUM)) {
        echo "<tr>";
        foreach ($ligne as $valeur) {
            echo "<td> $valeur </td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}
$result->free();
$idcom->close();
?>
<style>
.boutons-nav { display: flex; gap: 15px; margin-top: 20px; }
.btn-quitter { background-color: #f90909; color: white; padding: 10px 25px; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; transition: background 0.3s; }
.btn-quitter:hover { background-color: #ea9696; }
</style>
<div class="boutons-nav">
    <a href="accueil.html">
        <button type="button" class="btn-quitter">Quitter</button>
    </a>
</div>
</body>
</html>