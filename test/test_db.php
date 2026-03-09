<?php
$host = 'localhost';
$dbname = 'clinique_rdv';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    echo "✅ Connexion réussie ! Base de données prête.";
} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
?>