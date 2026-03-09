<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'medecin') {
    header('Location: ../index.php');
    exit;
}
$pageTitle = "Mes congés";
$root = "../";
include '../includes/header.php';
require_once '../config/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
    $date = $_POST['date_specifique'];
    $debut = $_POST['heure_debut'];
    $fin = $_POST['heure_fin'];
    $disponible = isset($_POST['est_disponible']) ? 1 : 0;
    if ($date !== '' && $debut !== '' && $fin !== '') {
        $stmt = $pdo->prepare("INSERT INTO disponibilites (medecin_id, date_specifique, heure_debut, heure_fin, est_disponible) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $date, $debut, $fin, $disponible]);
    }
}
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM disponibilites WHERE id = ? AND medecin_id = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
}
$stmt = $pdo->prepare("SELECT * FROM disponibilites WHERE medecin_id = ? AND date_specifique IS NOT NULL ORDER BY date_specifique DESC");
$stmt->execute([$_SESSION['user_id']]);
$exceptions = $stmt->fetchAll();
?>
<div class="container">
    <h1>📅 Gérer mes congés et indisponibilités</h1>
    <form method="post">
        <div class="form-group">
            <label for="date_specifique">Date</label>
            <input type="date" id="date_specifique" name="date_specifique" required>
        </div>
        <div class="form-group">
            <label for="heure_debut">Heure début</label>
            <input type="time" id="heure_debut" name="heure_debut" value="00:00" required>
        </div>
        <div class="form-group">
            <label for="heure_fin">Heure fin</label>
            <input type="time" id="heure_fin" name="heure_fin" value="23:59" required>
        </div>
        <div class="form-group">
            <label>
                <input type="checkbox" name="est_disponible" value="1"> Jour travaillé (si décoché = congé)
            </label>
        </div>
        <button type="submit" name="ajouter" class="btn">Ajouter</button>
    </form>
    <h2>Exceptions</h2>
    <?php if (count($exceptions) > 0): ?>
        <table>
            <tr><th>Date</th><th>Début</th><th>Fin</th><th>Disponible</th><th>Action</th></tr>
            <?php foreach ($exceptions as $e): ?>
            <tr>
                <td><?= $e['date_specifique'] ?></td>
                <td><?= $e['heure_debut'] ?></td>
                <td><?= $e['heure_fin'] ?></td>
                <td><?= $e['est_disponible'] ? 'Oui' : 'Non' ?></td>
                <td><a href="?supprimer=<?= $e['id'] ?>" class="btn btn-delete" onclick="return confirm('Supprimer ?')">🗑️</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Aucune exception.</p>
    <?php endif; ?>
    <p><a href="dashboard.php" class="btn">Retour</a></p>
</div>
<?php include '../includes/footer.php'; ?>