<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
    <link rel="stylesheet" href="styless.css">
</head>
<body>
    <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post"
enctype="application/x-www-form-urlencoded">
        <label for="identifiant">Identifiant :</label>
    <input type="text" id="identifiant" name="identifiant" placeholder="Entrez votre identifiant"><br>
    <label for="designation">Designation :</label>
    <input type="text" id="nom" name="designation" ><br>
    <label for="prix">Prix :</label>
    <input type="number" id="prenom" name="prix" ><br>
    <label for="categorie">Catégorie:</label>
    <input type="text" id="contact" name="categorie" ><br>
    <div class="buttons">
    <input type="submit" name="envoi" value="envoyer">
   &nbsp;
   <input type="reset" name="effacer" value="effacer"> 
   </div>
</form>
    <?php
      include("exemple15.2.php");
    $mode = "local";
   $db = ($mode == "local") ? "magasin" : "if0_41955596_magasin";
     $idcom = connexobjet($db);
      if(!empty($_POST['identifiant'])&& !empty($_POST['designation'])&& !empty($_POST['prix'])&& !empty($_POST['categorie'])) 
     {
   
      $identifiant=$idcom->escape_string($_POST['identifiant']); 
      $designation=$idcom->escape_string($_POST['designation']); 
      $prix=$idcom->escape_string($_POST['prix']); 
      $categorie=$idcom->escape_string($_POST['categorie']); 
  
      // Requête SQL
       $requete="INSERT INTO article(id_article,design,prix,categorie) VALUES('$identifiant','$designation','$prix','$categorie')";
      $result=$idcom->query($requete); 
      if(!$result)
      {
      echo $idcom->errno;
        echo $idcom->error;
       echo "<script type=\"text/javascript\">
     alert('Erreur : ".$idcom->error."')</script>";
      }
     else
  {
    echo "<script type=\"text/javascript\">
    alert('Vous êtes enregistré. Votre identifiant est :
    ".   $idcom->insert_id."')</script>"; 
    $idcom->close();
  }
}
else {echo "<h3>Formulaire à compléter !</h3>";}
?>
</body>
</html>