<?php
require_once 'config/db.php';
$medecins = [
    ['nom' => 'Dr. Martin Dupont', 'email' => 'martin@clinique.fr', 'password' => '123456'],
    ['nom' => 'Dr. Sophie Legrand', 'email' => 'sophie@clinique.fr', 'password' => '123456'],
    ['nom' => 'Dr. Ahmed Benali', 'email' => 'ahmed@clinique.fr', 'password' => '123456']
];
foreach ($medecins as $m) {
    $hash = password_hash($m['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (nom, email, password, role) VALUES (?, ?, ?, 'medecin')");
    $stmt->execute([$m['nom'], $m['email'], $hash]);
    echo "Médecin {$m['nom']} ajouté.<br>";
}
?>