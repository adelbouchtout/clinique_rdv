<?php
session_start();
require_once '../config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    // Déterminer le rôle en fonction du bouton cliqué
    if (isset($_POST['inscrire_patient'])) {
        $role = 'patient';
    } elseif (isset($_POST['inscrire_professionnel'])) {
        $role = 'medecin';
    } else {
        $role = ''; // ne devrait pas arriver
    }

    if (empty($nom) || empty($email) || empty($password)) {
        $error = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email invalide.";
    } elseif (strlen($password) < 6) {
        $error = "Le mot de passe doit faire au moins 6 caractères.";
    } elseif ($password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas.";
    } elseif (empty($role)) {
        $error = "Veuillez choisir un type d'inscription.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Cet email est déjà utilisé.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nom, email, password, role) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$nom, $email, $hashed, $role])) {
                $success = "Inscription réussie ! Redirection...";
                header("refresh:2;url=login.php");
            } else {
                $error = "Erreur lors de l'inscription.";
            }
        }
    }
}

$pageTitle = "Inscription";
$root = "../";
$hideNav = true;
include '../includes/header.php';
?>

<div class="container">
    <h1>📝 Inscription</h1>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="form-group">
            <label for="nom">Nom complet</label>
            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Mot de passe (6 caractères min)</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirmer le mot de passe</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        <div style="display: flex; gap: 10px; justify-content: center;">
            <button type="submit" name="inscrire_patient" class="btn">📝 Inscrire patient</button>
            <button type="submit" name="inscrire_professionnel" class="btn">👨‍⚕️ Inscrire professionnel</button>
        </div>
    </form>
    <p>Déjà un compte ? <a href="login.php">Connectez-vous</a></p>
    <p><a href="../index.php">Retour à l'accueil</a></p>
</div>

<?php include '../includes/footer.php'; ?>