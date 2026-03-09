<?php
require_once 'config/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $pdo->prepare("UPDATE users SET role = 'admin' WHERE email = ?");
        if ($stmt->execute([$email])) {
            $message = "✅ L'utilisateur $email est maintenant admin.";
        } else {
            $message = "❌ Utilisateur non trouvé.";
        }
    } else {
        $message = "❌ Email invalide.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Créer admin</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<div class="container">
    <h1>👑 Créer un administrateur</h1>
    <?php if ($message): ?><div class="alert"><?= $message ?></div><?php endif; ?>
    <form method="post">
        <div class="form-group">
            <label>Email de l'utilisateur :</label>
            <input type="email" name="email" required>
        </div>
        <button type="submit" class="btn">Rendre admin</button>
    </form>
    <p><a href="index.php">Retour à l'accueil</a></p>
</div>
</body>
</html>