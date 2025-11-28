<?php 
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/utils.php';
require_once __DIR__ . '/../core/auth.php';

require_admin();

function get_count($pdo, $table, $where = '') {
    try {
        $sql = "SELECT COUNT(*) as c FROM $table";
        if ($where) $sql .= " WHERE $where";
        $stmt = $pdo->query($sql);
        $row = $stmt->fetch();
        return $row['c'] ?? 0;
    } catch (Exception $e) {
        return 0;
    }
}

$totalMembers = get_count($pdo, 'users');
$totalEquipment = get_count($pdo, 'equipment');
$pendingRequests = get_count($pdo, 'borrow_requests', "status='Pending'");
$totalAnnouncements = get_count($pdo, 'announcements');
$upcomingEvents = get_count($pdo, 'events', "MONTH(event_date) = MONTH(CURDATE())");

$recentMembers = $pdo->query("SELECT * FROM users ORDER BY id DESC LIMIT 5")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <h2 style="text-align:center;">Welcome Back, Admin!</h2>
    <p style="color:#6b7280; margin-bottom:32px; text-align:center;">Here's a quick overview of the system.</p>

    <div class="row" style="grid-template-columns:repeat(5,1fr); gap:16px; margin-bottom:40px;">
        <div class="card">
            <h3>Total Members</h3>
            <p style="font-size:32px; text-align:center;"><?= $totalMembers ?></p>
            <small style="display:block; text-align:center;">Registered users</small><br>
            <a class="btn" href="<?= asset('admin/members.php') ?>">View Members</a>
        </div>

        <div class="card">
            <h3>Equipment Items</h3>
            <p style="font-size:32px; text-align:center;"><?= $totalEquipment ?></p>
            <small style="display:block; text-align:center;">Inventory</small><br>
            <a class="btn" href="<?= asset('admin/equipment.php') ?>">View Equipment</a>
        </div>

        <div class="card">
            <h3>Pending Borrow Requests</h3>
            <p style="font-size:32px; text-align:center;"><?= $pendingRequests ?></p>
            <small style="display:block; text-align:center;">Needs approval</small><br>
            <a class="btn" href="<?= asset('equipment/approve.php') ?>">Approve Requests</a>
        </div>

        <div class="card">
            <h3>Active Announcements</h3>
            <p style="font-size:32px; text-align:center;">
                <?php 
                try {
                    $stmt = $pdo->query("SELECT COUNT(*) as c FROM announcements WHERE status='Published'");
                    $row = $stmt->fetch();
                    echo $row['c'] ?? 0;
                } catch (Exception $e) {
                    echo $totalAnnouncements;
                }
                ?>
            </p>
            <small style="display:block; text-align:center;">Published</small><br>
            <a class="btn" href="<?= asset('admin/announcement.php') ?>">View Announcements</a>
        </div>

        <div class="card">
            <h3>Upcoming Events</h3>
            <p style="font-size:32px; text-align:center;"><?= $upcomingEvents ?></p>
            <small style="display:block; text-align:center;">This month</small><br>
            <a class="btn" href="<?= asset('admin/events.php') ?>">View Events</a>
        </div>
    </div>

    <!-- Pending Borrow Requests -->
    <?php
    try {
        $pendingBorrows = $pdo->query("
            SELECT br.*, e.name as eqname, u.name as uname 
            FROM borrow_requests br 
            JOIN equipment e ON e.id = br.equipment_id 
            JOIN users u ON u.id = br.requester_id 
            WHERE br.status = 'Pending' 
            ORDER BY br.requested_at DESC 
            LIMIT 5
        ")->fetchAll();
    } catch (Exception $e) {
        $pendingBorrows = [];
    }
    ?>
    
    <?php if (!empty($pendingBorrows)): ?>
    <div class="card" style="margin-bottom: 24px;">
        <h3 style="margin-top:0; margin-bottom:16px;">Pending Borrow Requests</h3>
        <table class="table" style="text-align:center;">
            <thead>
                <tr style="background:#f3f3f3;">
                    <th>Equipment</th>
                    <th>Requester</th>
                    <th>Requested Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendingBorrows as $req): ?>
                <tr>
                    <td><?= htmlspecialchars($req['eqname']) ?></td>
                    <td><?= htmlspecialchars($req['uname']) ?></td>
                    <td><?= date('Y-m-d H:i', strtotime($req['requested_at'])) ?></td>
                    <td>
                        <a href="<?= asset('equipment/approve.php?id='.$req['id'].'&action=approve') ?>" 
                           class="btn btn-small">Approve</a>
                        <a href="<?= asset('equipment/approve.php?id='.$req['id'].'&action=reject') ?>" 
                           class="btn btn-small btn-danger">Reject</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="<?= asset('equipment/approve.php') ?>" class="btn" style="margin-top: 16px;">View All Requests</a>
    </div>
    <?php endif; ?>

    <div class="card" style="background:var(--maroon); padding:24px;">
        <h3 style="margin-top:0; text-align:center; color:white; margin-bottom:16px;">Recent Members</h3>
        <table class="table" style="text-align:center; background:#ffffff; border-radius:12px; overflow:hidden;">
            <thead>
                <tr style="background:#f3f3f3;">
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentMembers as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= $user['role'] ?></td>
                    <td>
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
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
