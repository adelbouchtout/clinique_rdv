<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?? 'Clinique' ?></title>
<link rel="stylesheet" href="<?= $root ?>assets/css/style.css">
</head>

<body>

<?php if (!isset($hideNav) || !$hideNav): ?>

<nav class="navbar">

<div class="nav-container">

<a href="<?= $root ?>index.php" class="nav-logo">🏥 Clinique</a>

<ul class="nav-links" style="list-style:none;margin:0;padding:0;">

<?php if (isset($_SESSION['user_id'])): ?>

<li class="nav-item" style="list-style:none;">
<span class="nav-user">👤 <?= htmlspecialchars($_SESSION['user_nom']) ?></span>
</li>

<?php if ($_SESSION['user_role'] === 'admin'): ?>
<li class="nav-item" style="list-style:none;">
<a href="<?= $root ?>admin/dashboard.php" class="nav-link">📊 Admin</a>
</li>
<?php endif; ?>

<?php if ($_SESSION['user_role'] === 'medecin'): ?>
<li class="nav-item" style="list-style:none;">
<a href="<?= $root ?>medecin/dashboard.php" class="nav-link">👨‍⚕️ Espace Médecin</a>
</li>>
<?php endif; ?>

<li class="nav-item" style="list-style:none;">
<a href="<?= $root ?>rendezvous/list.php" class="nav-link">📋 Mes RDV</a>
</li>

<li class="nav-item" style="list-style:none;">
<a href="<?= $root ?>rendezvous/create.php" class="nav-link">➕ Prendre RDV</a>
</li>

<li class="nav-item" style="list-style:none;">
    <a href="<?= $root ?>auth/logout.php" class="nav-link">🚪 Déconnexion</a>
</li>

<?php else: ?>

<li class="nav-item" style="list-style:none;">
    <a href="<?= $root ?>auth/login.php" class="nav-link">Connexion</a>
</li>

<li class="nav-item" style="list-style:none;">
    <a href="<?= $root ?>auth/register.php" class="nav-link">Inscription</a>
</li>

<?php endif; ?>

</ul>

</div>

</nav>

<?php endif; ?>

<main class="content">