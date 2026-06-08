<!DOCTYPE html>
<html lang="fr">
<head>
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
<title>Lecture de la table article</title>
<style type="text/css" >
table {border-style:double;border-width: 3px;border-color: red;background-color:
yellow;}
</style>
</head>
<body>
<?php
include("exemple15.2.php"); 
$idcom=connexobjet("magasin");
$requete="SELECT * FROM article ORDER BY categorie"; 
$result=$idcom->query($requete); 
if(!$result) 
{
echo "Lecture impossible"; 
}
else 
{
$nbart=$result->num_rows; 
 
echo "<h3>Tous nos articles par catégorie</h3>";
echo "<h4>Il y a $nbart articles en magasin</h4>"; 
echo "<table border=\"1\">";
echo 
"<tr><th>Code 
article</th> 
<th>Description</th>
<th>Prix</th>
<th>Catégorie</th>
</tr>";
while($ligne=$result->fetch_array(MYSQLI_NUM)) 
{
echo "<tr>";
foreach($ligne as $valeur) 
{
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
    .boutons-nav {
    display: flex;
    gap: 15px;
    margin-top: 20px;
}

.btn-ajouter {
    background-color: #062507;
    color: white;
    padding: 10px 25px;
    border: none;
    border-radius: 10px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s;
}

.btn-ajouter:hover {
    background-color: #79d67f;
}

.btn-quitter {
    background-color: #f90909;
    color: white;
    padding: 10px 25px;
    border: none;
    border-radius: 10px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s;
}

.btn-quitter:hover {
    background-color: #ea9696;
}
</style>
<div class="boutons-nav">
<a href="articles ajout.php">
<button type="submit" class="btn-ajouter">Ajouter Articles</button>
</a>
<a href="accueil.html">
<button type="submit" class="btn-quitter">Quitter</button>
</a>
</div>
</body>
</html>
