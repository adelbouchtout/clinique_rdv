<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}
require_once '../config/db.php';

$stmt = $pdo->prepare("SELECT r.*, u.nom as medecin_nom FROM rendezvous r LEFT JOIN users u ON r.medecin_id = u.id WHERE r.user_id = ? ORDER BY r.date_rdv DESC, r.heure_rdv DESC");
$stmt->execute([$_SESSION['user_id']]);
$rdvs = $stmt->fetchAll();

$pageTitle = "Mes rendez-vous";
$root = "../";
include '../includes/header.php';
?>

<div class="container">
    <h1>📋 Mes rendez-vous</h1>
    <?php if (count($rdvs) > 0): ?>
        <table>
            <tr><th>Date</th><th>Heure</th><th>Médecin</th><th>Motif</th><th>Statut</th></tr>
            <?php foreach ($rdvs as $rdv): ?>
            <tr>
                <td><?= htmlspecialchars($rdv['date_rdv']) ?></td>
                <td><?= htmlspecialchars($rdv['heure_rdv']) ?></td>
                <td><?= htmlspecialchars($rdv['medecin'] ?? 'Non assigné') ?></td>
                <td><?= htmlspecialchars($rdv['motif']) ?></td>
                <td><?= htmlspecialchars($rdv['statut']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p class="no-data">Aucun rendez-vous trouvé.</p>
    <?php endif; ?>
    <div class="actions">
        <a href="create.php" class="btn">➕ Prendre un rendez-vous</a>
        <a href="../index.php" class="btn">🏠 Retour à l'accueil</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>