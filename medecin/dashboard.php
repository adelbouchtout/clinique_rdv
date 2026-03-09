<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'medecin') {
    header('Location: ../index.php');
    exit;
}
$pageTitle = "Dashboard Médecin";
$root = "../";
include '../includes/header.php';
require_once '../config/db.php';
$stmt = $pdo->prepare("SELECT r.*, u.nom as patient_nom FROM rendezvous r JOIN users u ON r.user_id = u.id WHERE r.medecin_id = ? ORDER BY r.date_rdv, r.heure_rdv LIMIT 5");
$stmt->execute([$_SESSION['user_id']]);
$rdvs = $stmt->fetchAll();
?>
<div class="container">
    <h1>👨‍⚕️ Espace Médecin</h1>
    <p>Bienvenue Dr. <?= htmlspecialchars($_SESSION['user_nom']) ?></p>
    <div class="actions">
        <a href="horaires.php" class="btn">⏰ Gérer mes horaires</a>
        <a href="rendezvous.php" class="btn">📋 Tous mes rendez-vous</a>
    </div>
    <h2>Prochains rendez-vous</h2>
    <?php if (count($rdvs) > 0): ?>
        <table>
            <tr><th>Patient</th><th>Date</th><th>Heure</th><th>Motif</th></tr>
            <?php foreach ($rdvs as $rdv): ?>
            <tr>
                <td><?= htmlspecialchars($rdv['patient_nom']) ?></td>
                <td><?= htmlspecialchars($rdv['date_rdv']) ?></td>
                <td><?= htmlspecialchars($rdv['heure_rdv']) ?></td>
                <td><?= htmlspecialchars($rdv['motif']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Aucun rendez-vous à venir.</p>
    <?php endif; ?>
</div>
<?php include '../includes/footer.php'; ?>