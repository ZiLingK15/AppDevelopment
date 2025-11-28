<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../core/utils.php';
require_once __DIR__.'/../core/auth.php';

require_admin();

$id = (int)($_GET['id'] ?? 0);
$action = $_GET['action'] ?? null;

// ----- HANDLE ACTIONS (approve / reject / returned) -----
if ($id > 0 && $action) {
    try {
        if ($action === 'approve') {
            $stmt = $pdo->prepare("
                UPDATE borrow_requests 
                SET status = 'Approved', approved_by = ?, approved_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([current_user()['id'], $id]);
            flash('ok', 'Borrow request approved successfully.');
        } elseif ($action === 'reject') {
            $stmt = $pdo->prepare("
                UPDATE borrow_requests 
                SET status = 'Rejected', approved_by = ?, approved_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([current_user()['id'], $id]);
            flash('ok', 'Borrow request rejected.');
        } elseif ($action === 'returned') {
            $stmt = $pdo->prepare("
                UPDATE borrow_requests 
                SET status = 'Returned', returned_at = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$id]);
            flash('ok', 'Equipment marked as returned.');
        }

        audit($pdo, current_user()['id'], 'borrow.' . $action, "req#$id");
    } catch (Exception $e) {
        flash('error', 'Failed to update request: ' . $e->getMessage());
    }

    header('Location: ' . asset('equipment/approve.php'));
    exit;
}

// ----- AFTER POSSIBLE REDIRECT: SHOW PAGE -----
require_once __DIR__.'/../includes/header.php';
?>

<h2>Borrow Approvals</h2>

<?php if ($m = flash('ok')): ?>
    <div class="flash flash-success"><?= htmlspecialchars($m) ?></div>
<?php endif; ?>

<?php if ($m = flash('error')): ?>
    <div class="flash flash-error"><?= htmlspecialchars($m) ?></div>
<?php endif; ?>

<table class="table card">
    <thead>
        <tr>
            <th>Equipment</th>
            <th>Requester</th>
            <th>Requested Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $sql = "SELECT br.*, e.name AS eqname, u.name AS uname
            FROM borrow_requests br
            JOIN equipment e ON e.id = br.equipment_id
            JOIN users u ON u.id = br.requester_id
            ORDER BY br.requested_at DESC";
    foreach ($pdo->query($sql) as $r): ?>
        <tr>
            <td><?= htmlspecialchars($r['eqname']) ?></td>
            <td><?= htmlspecialchars($r['uname']) ?></td>
            <td><?= date('Y-m-d H:i', strtotime($r['requested_at'])) ?></td>
            <td>
                <span class="availability-badge availability-<?= strtolower($r['status']) ?>">
                    <?= htmlspecialchars($r['status']) ?>
                </span>
            </td>
            <td>
                <?php if ($r['status'] === 'Pending'): ?>
                    <a class="btn btn-small" href="?id=<?= $r['id'] ?>&action=approve">Approve</a>
                    <a class="btn btn-small btn-danger" href="?id=<?= $r['id'] ?>&action=reject">Reject</a>
                <?php elseif ($r['status'] === 'Approved'): ?>
                    <a class="btn btn-small" href="?id=<?= $r['id'] ?>&action=returned">Mark Returned</a>
                <?php else: ?>
                    <span style="color: #999;">-</span>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__.'/../includes/footer.php'; ?>
