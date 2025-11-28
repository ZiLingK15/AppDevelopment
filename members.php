<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/utils.php';
require_once __DIR__ . '/../core/auth.php';

require_admin();

$action = $_GET['action'] ?? null;
$id     = isset($_GET['id']) ? (int) $_GET['id'] : null;
$currentUserId = $_SESSION['user_id'] ?? null;

if ($action && $id) {
    if ($action === 'make_admin') {

        $stmt = $pdo->prepare("UPDATE users SET role = 'admin' WHERE id = ?");
        $stmt->execute([$id]);

    } elseif ($action === 'make_member') {

        $stmt = $pdo->prepare("UPDATE users SET role = 'member' WHERE id = ?");
        $stmt->execute([$id]);

    } elseif ($action === 'delete') {

        if ($id == $currentUserId) {
            flash('flash_message', 'You cannot delete your own account.');
        } else {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$id]);
            flash('flash_message', 'Member deleted successfully.');
        }
    }
    header('Location: ' . asset('admin/members.php'));
    exit;
}

$stmt = $pdo->query("SELECT id, name, email, role FROM users ORDER BY id DESC");
$members = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<?php show_flash_message(); ?>

<div class="container">
    <h2 style="text-align:center; margin-bottom:24px;">Members Management</h2>

    <table class="table card" style="text-align:center;">
        <thead>
            <tr>
                <th style="text-align:center;">ID</th>
                <th style="text-align:center;">Name</th>
                <th style="text-align:center;">Email</th>
                <th style="text-align:center;">Role</th>
                <th style="text-align:center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($members as $user): ?>
                <tr>
                    <td style="text-align:center;"><?= $user['id'] ?></td>
                    <td style="text-align:center;"><?= htmlspecialchars($user['name']) ?></td>
                    <td style="text-align:center;"><?= htmlspecialchars($user['email']) ?></td>
                    <td style="text-align:center;"><?= $user['role'] ?></td>
                    <td style="text-align:center;">

                        <?php if ($user['role'] === 'admin'): ?>

                            <a href="<?= asset('admin/members.php?action=make_member&id='.$user['id']) ?>" 
                               class="btn btn-small btn-warning">
                               Change to Member
                            </a>
                        <?php else: ?>

                            <a href="<?= asset('admin/members.php?action=make_admin&id='.$user['id']) ?>" 
                               class="btn btn-small">
                               Change to Admin
                            </a>
                        <?php endif; ?>

                        <a href="<?= asset('admin/members.php?action=delete&id='.$user['id']) ?>" 
                           class="btn btn-small btn-danger"
                           onclick="return confirm('Are you sure you want to delete this member?')">
                            Delete
                        </a>

                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
