<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/utils.php';
require_once __DIR__ . '/../core/auth.php';
require_login();

if (!is_member()) {
    header('Location: ' . asset('index.php'));
    exit;
}

$user_id = current_user()['id'];

// Get all borrow requests for the current member
$stmt = $pdo->prepare("
    SELECT br.*, e.name as equipment_name, e.type as equipment_type, e.description as equipment_description
    FROM borrow_requests br
    JOIN equipment e ON e.id = br.equipment_id
    WHERE br.requester_id = ?
    ORDER BY br.requested_at DESC
");
$stmt->execute([$user_id]);
$requests = $stmt->fetchAll();
?>

<div class="equipment-page">
    <div class="equipment-header">
        <div class="equipment-title-section">
            <h1 class="equipment-title">My Borrow Requests</h1>
            <p class="equipment-subtitle">View all your equipment borrow requests and their status</p>
        </div>
    </div>

    <?php if ($m = flash('ok')): ?>
        <div class="flash flash-success" style="margin-bottom: 20px;">
            <strong>✓ Success:</strong> <?= htmlspecialchars($m) ?>
        </div>
    <?php endif; ?>
    
    <?php if ($m = flash('error')): ?>
        <div class="flash flash-error" style="margin-bottom: 20px;">
            <strong>✗ Error:</strong> <?= htmlspecialchars($m) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($requests)): ?>
        <div class="card" style="text-align: center; padding: 40px;">
            <p style="font-size: 18px; color: #666;">You haven't made any borrow requests yet.</p>
            <a href="<?= asset('equipment/index.php') ?>" class="btn" style="margin-top: 20px;">Browse Equipment</a>
        </div>
    <?php else: ?>
        <div class="equipment-inventory-card">
            <div class="inventory-header">
                <h2 class="inventory-title">Request History</h2>
                <p class="inventory-subtitle">Track the status of your equipment borrow requests</p>
            </div>

            <div class="equipment-table-wrapper">
                <table class="equipment-table">
                    <thead>
                        <tr>
                            <th style="text-align:left">Equipment</th>
                            <th>Requested Date</th>
                            <th>Status</th>
                            <?php if (isset($requests[0]['borrow_date'])): ?>
                            <th>Borrow Date</th>
                            <th>Time Slot</th>
                            <?php endif; ?>
                            <th>Notes</th>
                            <?php if (isset($requests[0]['approved_at'])): ?>
                            <th>Approved/Rejected Date</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $req): ?>
                            <tr>
                                <td>
                                    <div class="equipment-name-cell">
                                        <span class="equipment-icon">📷</span>
                                        <div>
                                            <strong><?= htmlspecialchars($req['equipment_name']) ?></strong>
                                            <br>
                                            <small style="color: #666;"><?= htmlspecialchars($req['equipment_type']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?= date('Y-m-d H:i', strtotime($req['requested_at'])) ?></td>
                                <td>
                                    <?php
                                    $status_class = strtolower($req['status']);
                                    $status_colors = [
                                        'pending' => '#f59e0b',
                                        'approved' => '#10b981',
                                        'rejected' => '#ef4444',
                                        'returned' => '#6366f1'
                                    ];
                                    $status_color = $status_colors[$status_class] ?? '#666';
                                    ?>
                                    <span class="availability-badge" style="background-color: <?= $status_color ?>; color: white;">
                                        <?= htmlspecialchars($req['status']) ?>
                                    </span>
                                    <?php if ($req['status'] === 'Rejected'): ?>
                                        <br><small style="color: #ef4444; margin-top: 4px; display: block;">Request was rejected</small>
                                    <?php endif; ?>
                                </td>
                                <?php if (isset($requests[0]['borrow_date'])): ?>
                                <td><?= $req['borrow_date'] ? date('Y-m-d', strtotime($req['borrow_date'])) : 'N/A' ?></td>
                                <td><?= htmlspecialchars($req['borrow_time_slot'] ?? 'N/A') ?></td>
                                <?php endif; ?>
                                <td><?= htmlspecialchars($req['notes'] ?? 'N/A') ?></td>
                                <?php if (isset($requests[0]['approved_at'])): ?>
                                <td>
                                    <?php if ($req['approved_at']): ?>
                                        <?= date('Y-m-d H:i', strtotime($req['approved_at'])) ?>
                                    <?php elseif ($req['status'] === 'Rejected'): ?>
                                        <span style="color: #ef4444;">Rejected</span>
                                    <?php else: ?>
                                        <span style="color: #999;">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

