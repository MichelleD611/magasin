<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Ventes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f88f8f;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 2px 8px rgba(39, 34, 34, 0.66);
            border-radius: 14px;
        }
        thead {
            background-color: #4c87af;
            color: white;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 2px solid #ddd;
        }
        
        .retour {
            display: block;
            margin: 20px auto;
            text-align: center;
        }
        .retour a {
            text-decoration: none;
            background-color: #480c2d;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h2> Liste des Ventes</h2>

<?php
require_once 'config.php';
mysqli_set_charset($conn, "utf8");

// On part de la table LIGNE (qui a les 3 enregistrements)
// puis on joint client et article
$sql = "SELECT 
            client.nom,
            client.prenom,
            article.id_article,
            article.design,
            ligne.Montant
        FROM ligne
        LEFT JOIN commande ON ligne.id_com     = commande.id_com
        LEFT JOIN client   ON commande.id_client = client.id_client
        LEFT JOIN article  ON ligne.id_article = article.id_article
        ORDER BY client.nom ASC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo "<p style='color:red;'> Erreur : " . mysqli_error($conn) . "</p>";
} else {
    $nb = mysqli_num_rows($result);
    echo "<p style='text-align:center;'>Total : <strong>" . $nb . " vente(s)</strong></p>";
?>

<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>ID Article</th>
            <th>Désignation</th>
            <th>Montant (F)</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['nom'] ?? '—'); ?></td>
            <td><?php echo htmlspecialchars($row['prenom'] ?? '—'); ?></td>
            <td><?php echo htmlspecialchars($row['id_article'] ?? '—'); ?></td>
            <td><?php echo htmlspecialchars($row['design'] ?? '—'); ?></td>
            <td><?php echo htmlspecialchars($row['Montant'] ?? '—'); ?> F</td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<?php } mysqli_close($conn); ?>

<div class="retour">
    <a href="accueil.html">⬅ Retour à l'accueil</a>
    <a href="vendre.php">Ajouter une vente</a>
</div>

</body>
</html>