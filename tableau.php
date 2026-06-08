<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord</title>
</head>
<body>
    <h1>Bienvenue <?php echo $_SESSION['nom']; ?> 
    <?php echo $_SESSION['prenom']; ?> !</h1>
    
    <p>Login : <?php echo $_SESSION['login']; ?></p>
    
    <a href="index.html">Se déconnecter</a>
</body>
</html>