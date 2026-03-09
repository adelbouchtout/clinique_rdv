<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}
require_once '../config/db.php';

$error = '';
$success = '';

$stmt = $pdo->query("SELECT id, nom FROM users WHERE role = 'medecin' ORDER BY nom");
$medecins = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date_rdv = $_POST['date_rdv'] ?? '';
    $heure_rdv = $_POST['heure_rdv'] ?? '';
    $motif = trim($_POST['motif'] ?? '');
    $medecin_id = $_POST['medecin_id'] ?? 0;

    if (empty($date_rdv) || empty($heure_rdv) || empty($motif) || empty($medecin_id)) {
        $error = "Tous les champs sont obligatoires.";
    } else {
        $stmtMed = $pdo->prepare("SELECT nom FROM users WHERE id = ? AND role = 'medecin'");
        $stmtMed->execute([$medecin_id]);
        $medecin = $stmtMed->fetch();
        if (!$medecin) {
            $error = "Médecin invalide.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO rendezvous (user_id, medecin_id, date_rdv, heure_rdv, motif, medecin) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$_SESSION['user_id'], $medecin_id, $date_rdv, $heure_rdv, $motif, $medecin['nom']])) {
                $success = "Rendez-vous enregistré avec succès.";
            } else {
                $error = "Erreur lors de l'enregistrement.";
            }
        }
    }
}

$pageTitle = "Prendre rendez-vous";
$root = "../";
include '../includes/header.php';
?>

<div class="container">
    <h1>📅 Nouveau rendez-vous</h1>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="form-group">
            <label for="date_rdv">Date</label>
            <input type="date" id="date_rdv" name="date_rdv" required>
        </div>
        <div class="form-group">
            <label for="heure_rdv">Heure</label>
            <input type="time" id="heure_rdv" name="heure_rdv" required>
        </div>
        <div class="form-group">
            <label for="motif">Motif</label>
            <textarea id="motif" name="motif" rows="3" required></textarea>
        </div>
        <div class="form-group">
            <label for="medecin_id">Médecin</label>
            <select name="medecin_id" id="medecin_id" required>
                <option value="">Choisissez un médecin</option>
                <?php foreach ($medecins as $m): ?>
                    <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn">Enregistrer</button>
    </form>
    <p><a href="../index.php">Retour à l'accueil</a></p>
</div>

<?php include '../includes/footer.php'; ?>