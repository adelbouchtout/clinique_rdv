<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'medecin') {
    header('Location: ../index.php');
    exit;
}
$pageTitle = "Mes rendez-vous";
$root = "../";
include '../includes/header.php';
require_once '../config/db.php';
$stmt = $pdo->prepare("SELECT r.*, u.nom as patient_nom FROM rendezvous r JOIN users u ON r.user_id = u.id WHERE r.medecin_id = ? ORDER BY r.date_rdv DESC, r.heure_rdv DESC");
$stmt->execute([$_SESSION['user_id']]);
$rdvs = $stmt->fetchAll();
?>
<div class="container">
    <h1>📋 Tous mes rendez-vous</h1>
    <?php if (count($rdvs) > 0): ?>
        <table>
            <tr><th>Patient</th><th>Date</th><th>Heure</th><th>Motif</th><th>Statut</th></tr>
            <?php foreach ($rdvs as $rdv): ?>
            <tr>
                <td><?= htmlspecialchars($rdv['patient_nom']) ?></td>
                <td><?= htmlspecialchars($rdv['date_rdv']) ?></td>
                <td><?= htmlspecialchars($rdv['heure_rdv']) ?></td>
                <td><?= htmlspecialchars($rdv['motif']) ?></td>
                <td><?= htmlspecialchars($rdv['statut']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Aucun rendez-vous.</p>
    <?php endif; ?>
    <p><a href="dashboard.php" class="btn">Retour</a></p>
</div>
<?php include '../includes/footer.php'; ?>