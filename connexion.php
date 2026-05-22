<?php
// ============================================
// connexion.php - Connexion base de données
// Guide Touristique Burkina Faso
// ============================================

$host     = "localhost";
$user     = "root";
$password = "";
$database = "gestion_burkina_tourisme";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("
    <div style='background:#c0392b;color:#fff;padding:20px;text-align:center;font-family:sans-serif;'>
        ❌ Erreur de connexion : " . mysqli_connect_error() . "
        <br><small>Vérifiez que XAMPP/WAMP est démarré et la base créée.</small>
    </div>");
}

mysqli_set_charset($conn, "utf8");
?>
