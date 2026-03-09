<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = "Accueil";
$root = "";
$hideNav = !isset($_SESSION['user_id']);
include 'includes/header.php';
?>
<div class="container">
    <h1>🏥 Gestion des rendez-vous</h1>
    <?php if (isset($_SESSION['user_id'])): ?>
        <p>Bonjour <strong><?= htmlspecialchars($_SESSION['user_nom']) ?></strong> !</p>
        <div class="actions">
            <a href="rendezvous/create.php" class="btn">📅 Prendre rendez-vous</a>
            <a href="rendezvous/list.php" class="btn">📋 Mes rendez-vous</a>
            <?php if ($_SESSION['user_role'] === 'admin'): ?>
                <a href="admin/dashboard.php" class="btn">👨‍⚕️ Admin</a>
            <?php endif; ?>
            <?php if ($_SESSION['user_role'] === 'medecin'): ?>
                <a href="medecin/dashboard.php" class="btn">👨‍⚕️ Espace Médecin</a>
            <?php endif; ?>
            <a href="auth/logout.php" class="btn btn-logout">🚪 Déconnexion</a>
        </div>
    <?php else: ?>
        <p>Pour prendre rendez-vous, connectez-vous ou inscrivez-vous.</p>
        <div class="actions">
            <a href="auth/login.php" class="btn">👤 Connexion patient</a>
            <a href="auth/register.php" class="btn">📝 Inscription</a>
            <a href="auth/login_pro.php" class="btn">👨‍⚕️ Espace professionnel</a>
        </div>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>