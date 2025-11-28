<?php 
require_once __DIR__.'/../includes/header.php';
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../core/csrf.php';
require_once __DIR__.'/../core/utils.php';
require_once __DIR__.'/../core/auth.php';
require_admin();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $qty = (int)($_POST['qty'] ?? 1);
    $condition_label = $_POST['condition_label'] ?? 'Good';
    $status = $_POST['status'] ?? 'Available';
    $description = trim($_POST['description'] ?? '');
    $remark = trim($_POST['remark'] ?? '');
    
    if (empty($name) || empty($type)) {
        flash('error', 'Equipment name and type are required.');
    } else {
        try {
            if ($id > 0) {
                // Update existing equipment
                $stmt = $pdo->prepare("UPDATE equipment SET name=?, type=?, qty=?, condition_label=?, status=?, description=?, remark=? WHERE id=?");
                $stmt->execute([$name, $type, $qty, $condition_label, $status, $description, $remark, $id]);
                audit($pdo, current_user()['id'], 'equipment.update', "eq#$id");
                flash('ok', 'Equipment updated successfully.');
            } else {
                // Create new equipment
                $stmt = $pdo->prepare("INSERT INTO equipment (name, type, qty, condition_label, status, description, remark) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $type, $qty, $condition_label, $status, $description, $remark]);
                audit($pdo, current_user()['id'], 'equipment.create', $name);
                flash('ok', 'Equipment added successfully.');
            }
            header('Location: ' . asset('admin/equipment.php'));
            exit;
        } catch (Exception $e) {
            flash('error', 'Failed to save equipment: ' . $e->getMessage());
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $delete_qty = isset($_GET['qty']) ? (int)$_GET['qty'] : null;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM equipment WHERE id=?");
        $stmt->execute([$id]);
        $eq = $stmt->fetch();
        
        if ($eq) {
            if ($delete_qty !== null && $delete_qty > 0 && $delete_qty < $eq['qty']) {
                // Delete partial quantity
                $new_qty = $eq['qty'] - $delete_qty;
                $stmt = $pdo->prepare("UPDATE equipment SET qty=? WHERE id=?");
                $stmt->execute([$new_qty, $id]);
                audit($pdo, current_user()['id'], 'equipment.delete', "Deleted $delete_qty units of {$eq['name']}");
                flash('ok', "Deleted $delete_qty unit(s) of {$eq['name']}. Remaining: $new_qty");
            } else {
                // Delete entire equipment
                $stmt = $pdo->prepare("DELETE FROM equipment WHERE id=?");
                $stmt->execute([$id]);
                audit($pdo, current_user()['id'], 'equipment.delete', $eq['name']);
                flash('ok', 'Equipment deleted successfully.');
            }
        }
        header('Location: ' . asset('admin/equipment.php'));
        exit;
    } catch (Exception $e) {
        flash('error', 'Failed to delete equipment.');
    }
}

// Fetch equipment with borrow counts
try {
    $equipment = $pdo->query("
        SELECT e.*, 
        COUNT(br.id) as borrowed_count,
        COALESCE(SUM(CASE WHEN br.status IN ('Pending', 'Approved') THEN 1 ELSE 0 END), 0) as active_borrows
        FROM equipment e 
        LEFT JOIN borrow_requests br ON br.equipment_id = e.id AND br.status IN ('Pending', 'Approved')
        GROUP BY e.id
        ORDER BY e.name ASC
    ")->fetchAll();
} catch (Exception $e) {
    $equipment = $pdo->query("SELECT e.*, 0 as active_borrows FROM equipment e ORDER BY e.name ASC")->fetchAll();
}

// Get equipment to edit
$edit_equipment = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM equipment WHERE id=?");
    $stmt->execute([$edit_id]);
    $edit_equipment = $stmt->fetch();
}
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container equipment-page">
    <?php if ($m = flash('ok')): ?>
        <div class="flash flash-success"><?= htmlspecialchars($m) ?></div>
    <?php endif; ?>
    
    <?php if ($m = flash('error')): ?>
        <div class="flash flash-error"><?= htmlspecialchars($m) ?></div>
    <?php endif; ?>

    <div class="equipment-header">
        <div class="equipment-title-section">
            <h2>Equipment Management</h2>
            <p class="equipment-subtitle">Manage equipment inventory, availability, and conditions</p>
        </div>
    </div>

    <!-- Handle approve/reject actions -->
    <?php
    if (isset($_GET['action']) && isset($_GET['req_id'])) {
        $req_id = (int)$_GET['req_id'];
        $action = $_GET['action'];
        
        // Verify CSRF token
        $csrf_token = $_GET['csrf'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $csrf_token)) {
            flash('error', 'Invalid security token. Please try again.');
        } else {
            try {
                if ($action === 'approve') {
                    $pdo->prepare("UPDATE borrow_requests SET status='Approved',approved_by=?,approved_at=NOW() WHERE id=?")->execute([current_user()['id'], $req_id]);
                    flash('ok', 'Borrow request approved successfully.');
                } elseif ($action === 'reject') {
                    $pdo->prepare("UPDATE borrow_requests SET status='Rejected',approved_by=?,approved_at=NOW() WHERE id=?")->execute([current_user()['id'], $req_id]);
                    flash('ok', 'Borrow request rejected.');
                } elseif ($action === 'returned') {
                    $pdo->prepare("UPDATE borrow_requests SET status='Returned',returned_at=NOW() WHERE id=?")->execute([$req_id]);
                    flash('ok', 'Equipment marked as returned.');
                }
                audit($pdo, current_user()['id'], 'borrow.' . $action, "req#$req_id");
                header('Location: ' . asset('admin/equipment.php'));
                exit;
            } catch (Exception $e) {
                flash('error', 'Failed to update request: ' . $e->getMessage());
            }
        }
    }

    // Fetch pending borrow requests
    $pending_requests = $pdo->query("
        SELECT br.*, e.name eqname, u.name uname, u.utm_id 
        FROM borrow_requests br 
        JOIN equipment e ON e.id=br.equipment_id 
        JOIN users u ON u.id=br.requester_id
        WHERE br.status = 'Pending'
        ORDER BY br.requested_at DESC
    ")->fetchAll();

    // Fetch all borrow requests for display
    $all_requests = $pdo->query("
        SELECT br.*, e.name eqname, u.name uname, u.utm_id 
        FROM borrow_requests br 
        JOIN equipment e ON e.id=br.equipment_id 
        JOIN users u ON u.id=br.requester_id
        ORDER BY br.requested_at DESC
        LIMIT 20
    ")->fetchAll();
    ?>

    <!-- Pending Borrow Requests Section -->
    <?php if (!empty($pending_requests)): ?>
    <div class="card" style="margin-bottom: 24px; border-left: 4px solid #f59e0b;">
        <h3 style="margin-top: 0; color: #f59e0b;">⚠️ Pending Borrow Requests (<?= count($pending_requests) ?>)</h3>
        <div style="overflow-x: auto;">
            <table class="table" style="width: 100%; margin-top: 16px;">
                <thead>
                    <tr>
                        <th>Equipment</th>
                        <th>Requester</th>
                        <th>UTM ID</th>
                        <th>Requested Date</th>
                        <?php if (isset($pending_requests[0]['borrow_date'])): ?>
                        <th>Borrow Date</th>
                        <th>Time Slot</th>
                        <?php endif; ?>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pending_requests as $req): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($req['eqname']) ?></strong></td>
                        <td><?= htmlspecialchars($req['uname']) ?></td>
                        <td><?= htmlspecialchars($req['utm_id']) ?></td>
                        <td><?= date('Y-m-d H:i', strtotime($req['requested_at'])) ?></td>
                        <?php if (isset($pending_requests[0]['borrow_date'])): ?>
                        <td><?= $req['borrow_date'] ? date('Y-m-d', strtotime($req['borrow_date'])) : 'N/A' ?></td>
                        <td><?= htmlspecialchars($req['borrow_time_slot'] ?? 'N/A') ?></td>
                        <?php endif; ?>
                        <td><?= htmlspecialchars($req['notes'] ?? 'N/A') ?></td>
                        <td>
                            <a class="btn btn-small" href="?req_id=<?= $req['id'] ?>&action=approve&csrf=<?= csrf_token() ?>" style="background: #10b981; color: white; margin-right: 4px;">Approve</a>
                            <a class="btn btn-small btn-danger" href="?req_id=<?= $req['id'] ?>&action=reject&csrf=<?= csrf_token() ?>" style="background: #ef4444; color: white;">Reject</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div style="margin-top: 16px;">
            <a href="<?= asset('equipment/approve.php') ?>" class="btn" style="background: #6366f1;">View All Requests</a>
        </div>
    </div>
    <?php endif; ?>

    <!-- Add/Edit Equipment Form -->
    <div class="card" style="margin-bottom: 24px;">
        <h3><?= $edit_equipment ? 'Edit' : 'Add' ?> Equipment</h3>
        <form method="post" id="equipmentForm">
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <?php if ($edit_equipment): ?>
                <input type="hidden" name="id" value="<?= $edit_equipment['id'] ?>">
            <?php endif; ?>
            
            <label>Equipment Name <span style="color: #dc2626;">*</span></label>
            <input type="text" name="name" value="<?= htmlspecialchars($edit_equipment['name'] ?? '') ?>" required style="width:100%; padding:8px; margin-bottom:12px;">
            
            <label>Type <span style="color: #dc2626;">*</span></label>
            <input type="text" name="type" value="<?= htmlspecialchars($edit_equipment['type'] ?? '') ?>" required style="width:100%; padding:8px; margin-bottom:12px;">
            
            <label>Quantity</label>
            <input type="number" name="qty" value="<?= $edit_equipment['qty'] ?? 1 ?>" min="1" required style="width:100%; padding:8px; margin-bottom:12px;">
            
            <label>Condition</label>
            <select name="condition_label" style="width:100%; padding:8px; margin-bottom:12px;">
                <option value="Excellent" <?= ($edit_equipment['condition_label'] ?? '') === 'Excellent' ? 'selected' : '' ?>>Excellent</option>
                <option value="Good" <?= ($edit_equipment['condition_label'] ?? 'Good') === 'Good' ? 'selected' : '' ?>>Good</option>
                <option value="Fair" <?= ($edit_equipment['condition_label'] ?? '') === 'Fair' ? 'selected' : '' ?>>Fair</option>
                <option value="Poor" <?= ($edit_equipment['condition_label'] ?? '') === 'Poor' ? 'selected' : '' ?>>Poor</option>
            </select>
            
            <label>Status</label>
            <select name="status" style="width:100%; padding:8px; margin-bottom:12px;">
                <option value="Available" <?= ($edit_equipment['status'] ?? 'Available') === 'Available' ? 'selected' : '' ?>>Available</option>
                <option value="Borrowed" <?= ($edit_equipment['status'] ?? '') === 'Borrowed' ? 'selected' : '' ?>>Borrowed</option>
                <option value="Maintenance" <?= ($edit_equipment['status'] ?? '') === 'Maintenance' ? 'selected' : '' ?>>Maintenance</option>
            </select>
            
            <label>Description</label>
            <textarea name="description" rows="3" style="width:100%; padding:8px; margin-bottom:12px;"><?= htmlspecialchars($edit_equipment['description'] ?? '') ?></textarea>
            
            <label>Remark</label>
            <textarea name="remark" rows="2" style="width:100%; padding:8px; margin-bottom:12px;"><?= htmlspecialchars($edit_equipment['remark'] ?? '') ?></textarea>
            
            <button type="submit" class="btn"><?= $edit_equipment ? 'Update' : 'Add' ?> Equipment</button>
            <?php if ($edit_equipment): ?>
                <a href="<?= asset('admin/equipment.php') ?>" class="btn equipment-cencel-btn">Cancel</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="equipment-inventory-card card">
        <h3 class="equipment-table-title">Equipment Inventory</h3>
        <p class="equipment-table-subtitle">List of all photography equipment with details and availability</p>

        <table class="equipment-table">
            <thead>
                <tr>
                    <th>Equipment Name</th>
                    <th>Quantity</th>
                    <th>Type</th>
                    <th>Condition</th>
                    <th>Availability</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($equipment)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 20px;">No equipment found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($equipment as $eq): 
                        $available = (int)$eq['qty'] - (int)($eq['active_borrows'] ?? 0);
                        $statusText = '';
                        if ($eq['status'] === 'Maintenance') {
                            $statusText = 'Under maintenance';
                        } elseif ($available <= 0) {
                            $statusText = 'All units borrowed';
                        } elseif ($available < (int)$eq['qty']) {
                            $statusText = $available . ' available, ' . ($eq['active_borrows'] ?? 0) . ' borrowed';
                        } else {
                            $statusText = 'All available';
                        }
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($eq['name']) ?></td>
                        <td><?= $eq['qty'] ?></td>
                        <td><?= htmlspecialchars($eq['type']) ?></td>
                        <td><?= htmlspecialchars($eq['condition_label']) ?></td>
                        <td>
                            <span class="availability-badge availability-<?= strtolower($eq['status']) ?>">
                                <?= htmlspecialchars($eq['status']) ?>
                            </span>
                        </td>
                        <td><?= $statusText ?></td>
                    <td class="equipment-actions">
                            <button class="action-btn" data-action="view" data-id="<?= $eq['id'] ?>" title="View"><i class="bi bi-eye"></i></button>
                            <a href="?edit=<?= $eq['id'] ?>" class="action-btn" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            <button class="action-btn delete-btn" data-action="delete" data-id="<?= $eq['id'] ?>" data-name="<?= htmlspecialchars($eq['name'], ENT_QUOTES) ?>" data-qty="<?= $eq['qty'] ?>" title="Delete"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- View Equipment Modal -->
<div class="modal" id="viewModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="viewModalTitle">Equipment Details</h3>
            <button class="modal-close" onclick="closeModal('viewModal')">&times;</button>
        </div>
        <div class="modal-body" id="viewModalBody">
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal" id="deleteModal">
    <div class="modal-content modal-small">
        <div class="modal-header">
            <h3>Delete Equipment</h3>
            <button class="modal-close" onclick="closeModal('deleteModal')">&times;</button>
        </div>
        <div class="modal-body">
            <p id="deleteMessage"></p>
            <form id="deleteForm" method="get" style="margin-top: 16px;">
                <input type="hidden" name="delete" id="deleteId">
                <label>Quantity to delete:</label>
                <input type="number" name="qty" id="deleteQty" min="1" value="1" style="width:100%; padding:8px; margin-bottom:12px;">
                <small style="color: #666;">Leave empty or set to 0 to delete all units</small>
            </form>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn equipment-cencel-btn" onclick="closeModal('deleteModal')">Cancel</button>
            <button type="button" class="btn btn-danger" onclick="confirmDelete()">Delete</button>
        </div>
    </div>
</div>

<script>
const equipmentData = <?= json_encode($equipment) ?>;

function viewEquipment(id) {
    const eq = equipmentData.find(e => e.id == id);
    if (!eq) return;
    const available = eq.qty - (eq.active_borrows || 0);
    let statusText = '';
    if (eq.status === 'Maintenance') {
        statusText = 'Under maintenance';
    } else if (available <= 0) {
        statusText = 'All units borrowed';
    } else if (available < eq.qty) {
        statusText = available + ' available, ' + (eq.active_borrows || 0) + ' borrowed';
    } else {
        statusText = 'All available';
    }
    
    document.getElementById('viewModalTitle').textContent = eq.name;
    document.getElementById('viewModalBody').innerHTML = `
        <div class="detail-field"><strong>Equipment Name:</strong> ${eq.name}</div>
        <div class="detail-field"><strong>Quantity:</strong> ${eq.qty}</div>
        <div class="detail-field"><strong>Type:</strong> ${eq.type}</div>
        <div class="detail-field"><strong>Condition:</strong> ${eq.condition_label}</div>
        <div class="detail-field"><strong>Status:</strong> ${eq.status}</div>
        <div class="detail-field"><strong>Availability:</strong> ${statusText}</div>
        <div class="detail-field"><strong>Description:</strong> ${eq.description || 'N/A'}</div>
        <div class="detail-field"><strong>Remark:</strong> ${eq.remark || 'N/A'}</div>
    `;
    document.getElementById('viewModal').style.display = 'block';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function confirmDelete() {
    const form = document.getElementById('deleteForm');
    const qty = parseInt(document.getElementById('deleteQty').value) || 0;
    if (qty > 0) {
        form.action = '<?= asset('admin/equipment.php') ?>?delete=' + document.getElementById('deleteId').value + '&qty=' + qty;
    } else {
        form.action = '<?= asset('admin/equipment.php') ?>?delete=' + document.getElementById('deleteId').value;
    }
    form.submit();
}

// Event listeners
document.querySelectorAll('[data-action="view"]').forEach(btn => {
    btn.addEventListener('click', () => {
        viewEquipment(parseInt(btn.getAttribute('data-id')));
    });
});

document.querySelectorAll('[data-action="delete"]').forEach(btn => {
    btn.addEventListener('click', () => {
        const id = btn.getAttribute('data-id');
        const name = btn.getAttribute('data-name');
        const qty = parseInt(btn.getAttribute('data-qty'));
        
        document.getElementById('deleteId').value = id;
        document.getElementById('deleteQty').value = qty;
        document.getElementById('deleteQty').max = qty;
        document.getElementById('deleteMessage').textContent = `Are you sure you want to delete ${name}? You can delete all units or specify a quantity to delete.`;
        document.getElementById('deleteModal').style.display = 'block';
    });
});

window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
}
</script>

<?php require_once __DIR__.'/../includes/footer.php'; ?>
