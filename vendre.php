<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="form.css">
    <title>Vente effectuée</title>
</head>
<body>

<?php
require_once 'config.php';


if (isset($_POST['submit'])) {

    // ── Sécurisation des données ────────────────────────────
    $id_client  = mysqli_real_escape_string($conn, $_POST['id_client']);
    $nom        = mysqli_real_escape_string($conn, $_POST['nom']);
    $prenom     = mysqli_real_escape_string($conn, $_POST['prenom']);
    $age        = mysqli_real_escape_string($conn, $_POST['age']);
    $ville      = mysqli_real_escape_string($conn, $_POST['ville']);
    $adresse    = mysqli_real_escape_string($conn, $_POST['adresse']);
    $mail       = mysqli_real_escape_string($conn, $_POST['mail']);
    $num_tel    = mysqli_real_escape_string($conn, $_POST['numero']);
    $date       = mysqli_real_escape_string($conn, $_POST['date']);
    $id_article = mysqli_real_escape_string($conn, $_POST['id_article']);
    $design     = mysqli_real_escape_string($conn, $_POST['design']);
    $qte        = mysqli_real_escape_string($conn, $_POST['qte']);
    $prix_unit  = mysqli_real_escape_string($conn, $_POST['prix_unit']);
    $categorie  = mysqli_real_escape_string($conn, $_POST['categorie']);

    $montant = $qte * $prix_unit;

    // ── 1. CLIENT : insérer si inexistant ──────────────────
    $check_client = mysqli_query($conn, "SELECT id_client FROM client WHERE id_client = '$id_client'");

    if (mysqli_num_rows($check_client) == 0) {
        $req_client = "INSERT INTO client (id_client, nom, prenom, age, adresse, ville, mail, num_tel)
                       VALUES ('$id_client', '$nom', '$prenom', '$age', '$adresse', '$ville', '$mail', '$num_tel')";
        if (!mysqli_query($conn, $req_client)) {
            die("<p style='color:red;'>❌ Erreur client : " . mysqli_error($conn) . "</p>");
        }
    } else {
        echo "<p style='color:blue;'> Client existant, commande ajoutée à son compte.</p>";
    }

    // ── 2. ARTICLE : insérer si inexistant ─────────────────
    $check_article = mysqli_query($conn, "SELECT id_article FROM article WHERE id_article = '$id_article'");

    if (mysqli_num_rows($check_article) == 0) {
        $req_article = "INSERT INTO article (id_article, design, prix,categorie)
                        VALUES ('$id_article', '$design', '$prix_unit','$categorie')";
        if (!mysqli_query($conn, $req_article)) {
            die("<p style='color:red;'>❌ Erreur article : " . mysqli_error($conn) . "</p>");
        }
    }

    // ── 3. COMMANDE ────────────────────────────────────────
    $req_commande = "INSERT INTO commande ( `date`, id_client)
                     VALUES ( '$date', '$id_client')";
    if (!mysqli_query($conn, $req_commande)) {
        die("<p style='color:red;'>❌ Erreur commande : " . mysqli_error($conn) . "</p>");
    }
    $id_com=mysqli_insert_id($conn);

    // ── 4. LIGNE ───────────────────────────────────────────
    $req_ligne = "INSERT INTO ligne (id_article, id_com, quantite, Montant)
                  VALUES ('$id_article', '$id_com', '$qte', '$montant')";
    if (!mysqli_query($conn, $req_ligne)) {
        die("<p style='color:red;'>❌ Erreur ligne : " . mysqli_error($conn) . "</p>");
    }

    echo "<p style='color:green;font-weight:bold;'>✅ Vente effectuée avec succès !<br>
          Article : <strong>$design</strong><br>
          Montant total : <strong>" . number_format($montant, 0, ',', ' ') . " F</strong></p>";
}

mysqli_close($conn);
?>

<style>
    :root { --main-color: #0a2a66; --hover-color: #1a3a86; --text-color: #fff; }
    body {
        display: flex; flex-direction: column; align-items: center;
        justify-content: center; min-height: 100vh;
        background: #e39999; font-family: Arial, sans-serif;
    }
    a { text-decoration: none; margin: 10px; }
    button {
        background-color: var(--main-color); color: var(--text-color);
        border: none; padding: 12px 24px; font-size: 16px;
        border-radius: 6px; cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }
    button:hover { background-color: var(--hover-color); transform: scale(1.05); }
</style>

<a href="vendre.html"><button>Effectuer une autre vente</button></a>
<a href="accueil.html"><button>Quitter</button></a>

</body>
</html>