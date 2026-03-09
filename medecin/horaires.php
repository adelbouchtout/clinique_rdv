<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'medecin') {
    header('Location: ../index.php');
    exit;
}
$pageTitle = "Mes horaires";
$root = "../";
include '../includes/header.php';
require_once '../config/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
    $jour = $_POST['jour_semaine'];
    $debut = $_POST['heure_debut'];
    $fin = $_POST['heure_fin'];
    if ($jour !== '' && $debut !== '' && $fin !== '') {
        $stmt = $pdo->prepare("INSERT INTO disponibilites (medecin_id, jour_semaine, heure_debut, heure_fin) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $jour, $debut, $fin]);
    }
}
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM disponibilites WHERE id = ? AND medecin_id = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
}
$stmt = $pdo->prepare("SELECT * FROM disponibilites WHERE medecin_id = ? AND jour_semaine IS NOT NULL ORDER BY jour_semaine, heure_debut");
$stmt->execute([$_SESSION['user_id']]);
$horaires = $stmt->fetchAll();
?>
<div class="container">
    <h1>⏰ Gérer mes horaires récurrents</h1>
    <form method="post">
        <div class="form-group">
            <label for="jour_semaine">Jour de la semaine</label>
            <select name="jour_semaine" id="jour_semaine" required>
                <option value="1">Lundi</option>
                <option value="2">Mardi</option>
                <option value="3">Mercredi</option>
                <option value="4">Jeudi</option>
                <option value="5">Vendredi</option>
                <option value="6">Samedi</option>
                <option value="7">Dimanche</option>
            </select>
        </div>
        <div class="form-group">
            <label for="heure_debut">Heure début</label>
            <input type="time" id="heure_debut" name="heure_debut" required>
        </div>
        <div class="form-group">
            <label for="heure_fin">Heure fin</label>
            <input type="time" id="heure_fin" name="heure_fin" required>
        </div>
        <button type="submit" name="ajouter" class="btn">Ajouter</button>
    </form>
    <h2>Horaires actuels</h2>
    <?php if (count($horaires) > 0): ?>
        <table>
            <tr><th>Jour</th><th>Début</th><th>Fin</th><th>Action</th></tr>
            <?php foreach ($horaires as $h): ?>
            <tr>
                <td><?= $h['jour_semaine'] ?></td>
                <td><?= $h['heure_debut'] ?></td>
                <td><?= $h['heure_fin'] ?></td>
                <td><a href="?supprimer=<?= $h['id'] ?>" class="btn btn-delete" onclick="return confirm('Supprimer ?')">🗑️</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Aucun horaire défini.</p>
    <?php endif; ?>
    <p><a href="dashboard.php" class="btn">Retour</a></p>
</div>
<?php include '../includes/footer.php'; ?>