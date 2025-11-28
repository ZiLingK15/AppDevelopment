<?php require_once __DIR__ . '/../includes/header.php';
require_admin();
require_once __DIR__ . '/../config/db.php'; ?>
<h2>Audit Log</h2>
<table class="table card">
    <thead>
        <tr>
            <th>When</th>
            <th>User</th>
            <th>Action</th>
            <th>Details</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT a.*, u.name uname FROM audit_log a LEFT JOIN users u ON u.id=a.user_id ORDER BY a.id DESC LIMIT 200";
        foreach ($pdo->query($sql) as $r): ?>
            <tr>
                <td><?= $r['created_at'] ?></td>
                <td><?= $r['uname'] ?></td>
                <td><?= $r['action'] ?></td>
                <td><?= htmlspecialchars($r['details']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>