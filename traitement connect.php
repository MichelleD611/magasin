 <style>
button {
            background: color #fb6e6e;
            color:black;
            border: 3px;
            padding: 12px 24px;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            
        }

        button:hover {
            background-color: #dfd7d7;
            transform: scale(1.05);
        }</style>

 <?php
require_once 'config.php';
mysqli_set_charset($conn, "utf8");
$login = $_POST['login'];
$password = $_POST['motdepasse'];

$requete = "SELECT * FROM user WHERE login = '$login' AND Password = '$password'";
$result = mysqli_query($conn, $requete);

if (mysqli_num_rows($result) == 1) {
    header("Location: accueil.html");
    exit();
} else {
    echo "Identifiants incorrects<br>";
    echo '<a href="index.html"><button>Retour</button></a>';
    exit();
}

mysqli_close($conn);
?>