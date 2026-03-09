<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['change_role'])) {
        $userId = $_POST['user_id'];
        $newRole = $_POST['new_role'];
        $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->execute([$newRole, $userId]);
        $success = "Rôle modifié avec succès.";
    } elseif (isset($_POST['delete_user'])) {
        $userId = $_POST['user_id'];
        if ($userId != $_SESSION['user_id']) {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $success = "Utilisateur supprimé.";
        } else {
            $error = "Vous ne pouvez pas vous supprimer vous-même !";
        }
    } elseif (isset($_POST['ajouter_medecin'])) {
        $nom = trim($_POST['nom']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        if (!empty($nom) && !empty($email) && !empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nom, email, password, role) VALUES (?, ?, ?, 'medecin')");
            if ($stmt->execute([$nom, $email, $hashed])) {
                $success = "Médecin ajouté avec succès.";
            } else {
                $error = "Erreur lors de l'ajout.";
            }
        } else {
            $error = "Tous les champs sont obligatoires.";
        }
    }
}

$stmt = $pdo->query("SELECT r.*, u.nom as patient_nom FROM rendezvous r JOIN users u ON r.user_id = u.id ORDER BY r.date_rdv DESC, r.heure_rdv DESC");
$rdvs = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM users ORDER BY id");
$users = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM users WHERE role = 'medecin' ORDER BY nom");
$medecins = $stmt->fetchAll();

$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalRdv = $pdo->query("SELECT COUNT(*) FROM rendezvous")->fetchColumn();
$rdvToday = $pdo->query("SELECT COUNT(*) FROM rendezvous WHERE date_rdv = CURDATE()")->fetchColumn();

$pageTitle = "Dashboard Admin";
$root = "../";
include '../includes/header.php';
?>
<div class="container">
    <h1>👨‍⚕️ Administration</h1>
    <p>Bienvenue <strong><?= htmlspecialchars($_SESSION['user_nom']) ?></strong> (admin)</p>

    <div style="display: flex; justify-content: space-around; margin: 30px 0;">
        <div style="background: #667eea; color: white; padding: 20px; border-radius: 10px;">
            <h3><?= $totalUsers ?></h3>
            <p>Utilisateurs</p>
        </div>
        <div style="background: #764ba2; color: white; padding: 20px; border-radius: 10px;">
            <h3><?= $totalRdv ?></h3>
            <p>Rendez-vous totaux</p>
        </div>
        <div style="background: #e74c3c; color: white; padding: 20px; border-radius: 10px;">
            <h3><?= $rdvToday ?></h3>
            <p>Rendez-vous aujourd'hui</p>
        </div>
    </div>

    <h2>➕ Ajouter un médecin</h2>
    <?php if (isset($error)): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
    <?php if (isset($success)): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <form method="post" style="margin-bottom: 30px;">
        <div class="form-group" style="display: inline-block; width: 30%;">
            <label>Nom</label>
            <input type="text" name="nom" required>
        </div>
        <div class="form-group" style="display: inline-block; width: 30%;">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group" style="display: inline-block; width: 30%;">
            <label>Mot de passe</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" name="ajouter_medecin" class="btn">Ajouter</button>
    </form>

    <h2>👥 Liste des médecins</h2>
    <?php if (count($medecins) > 0): ?>
        <table>
            <tr><th>ID</th><th>Nom</th><th>Email</th><th>Actions</th></tr>
            <?php foreach ($medecins as $m): ?>
            <tr>
                <td><?= $m['id'] ?></td>
                <td><?= htmlspecialchars($m['nom']) ?></td>
                <td><?= htmlspecialchars($m['email']) ?></td>
                <td>
                    <form method="post" style="display:inline;" onsubmit="return confirm('Supprimer ce médecin ? Tous ses rendez-vous seront dissociés.');">
                        <input type="hidden" name="user_id" value="<?= $m['id'] ?>">
                        <button type="submit" name="delete_user" class="btn-delete" style="padding:5px;">🗑️ Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Aucun médecin enregistré.</p>
    <?php endif; ?>

    <h2>👥 Gestion des utilisateurs</h2>
    <table>
        <tr><th>ID</th><th>Nom</th><th>Email</th><th>Rôle</th><th>Actions</th></tr>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['nom']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                    <select name="new_role" onchange="this.form.submit()">
                        <option value="patient" <?= $user['role'] == 'patient' ? 'selected' : '' ?>>Patient</option>
                        <option value="medecin" <?= $user['role'] == 'medecin' ? 'selected' : '' ?>>Médecin</option>
                        <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                    <input type="hidden" name="change_role" value="1">
                </form>
            </td>
            <td>
                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                    <form method="post" style="display:inline;" onsubmit="return confirm('Supprimer cet utilisateur ? Tous ses rendez-vous seront également supprimés.');">
                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                        <button type="submit" name="delete_user" class="btn-delete" style="padding:5px;">🗑️</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>📋 Tous les rendez-vous</h2>
    <?php if (count($rdvs) > 0): ?>
        <table>
            <tr><th>Patient</th><th>Date</th><th>Heure</th><th>Motif</th><th>Médecin</th><th>Statut</th></tr>
            <?php foreach ($rdvs as $rdv): ?>
            <tr>
                <td><?= htmlspecialchars($rdv['patient_nom']) ?></td>
                <td><?= htmlspecialchars($rdv['date_rdv']) ?></td>
                <td><?= htmlspecialchars($rdv['heure_rdv']) ?></td>
                <td><?= htmlspecialchars($rdv['motif']) ?></td>
                <td><?= htmlspecialchars($rdv['medecin'] ?? '') ?></td>
                <td><?= htmlspecialchars($rdv['statut']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p class="no-data">Aucun rendez-vous pour le moment.</p>
    <?php endif; ?>

    <div class="actions">
        <a href="../index.php" class="btn">🏠 Retour à l'accueil</a>
        <a href="../auth/logout.php" class="btn btn-logout">🚪 Déconnexion</a>
    </div>
</div>
<?php include '../includes/footer.php'; ?>