<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/../core/auth.php';
require_login();

if (!is_member()) {
    header('Location: ' . asset('index.php'));
    exit;
}

$user_id = current_user()['id'];

// Handle return request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $request_id = (int)($_POST['request_id'] ?? 0);
    $return_date = $_POST['return_date'] ?? null;
    $return_time_slot = $_POST['return_time_slot'] ?? null;
    
    // Verify the request belongs to the current user and is approved
    $stmt = $pdo->prepare("SELECT * FROM borrow_requests WHERE id = ? AND requester_id = ? AND status = 'Approved'");
    $stmt->execute([$request_id, $user_id]);
    $request = $stmt->fetch();
    
    if ($request) {
        // Check if date columns exist
        try {
            $stmt = $pdo->prepare("SHOW COLUMNS FROM borrow_requests LIKE 'return_date'");
            $stmt->execute();
            $has_date_columns = $stmt->fetch();
            
            if ($has_date_columns && $return_date && $return_time_slot) {
                // Use date columns
                $pdo->prepare("UPDATE borrow_requests SET status = 'Returned', returned_at = NOW(), return_date = ?, return_time_slot = ? WHERE id = ?")
                    ->execute([$return_date, $return_time_slot, $request_id]);
            } else {
                // Fallback - update status only
                $pdo->prepare("UPDATE borrow_requests SET status = 'Returned', returned_at = NOW() WHERE id = ?")
                    ->execute([$request_id]);
            }
        } catch (Exception $e) {
            // Fallback - update status only
            $pdo->prepare("UPDATE borrow_requests SET status = 'Returned', returned_at = NOW() WHERE id = ?")
                ->execute([$request_id]);
        }
        
        audit($pdo, $user_id, 'equipment.return', "req#$request_id");
        flash('ok', 'Equipment return scheduled successfully!');
        header('Location: ' . asset('equipment/index.php'));
        exit;
    } else {
        flash('error', 'Invalid return request.');
    }
}

// Get all approved borrow requests for the current member
$stmt = $pdo->prepare("
    SELECT br.*, e.name as equipment_name, e.type as equipment_type
    FROM borrow_requests br
    JOIN equipment e ON e.id = br.equipment_id
    WHERE br.requester_id = ? AND br.status = 'Approved'
    ORDER BY br.approved_at DESC
");
$stmt->execute([$user_id]);
$borrowed_items = $stmt->fetchAll();
?>

<div class="equipment-page">
    <div class="equipment-header">
        <div class="equipment-title-section">
            <h1 class="equipment-title">Return Equipment</h1>
            <p class="equipment-subtitle">Return borrowed equipment that you've finished using</p>
        </div>
    </div>

    <?php if ($m = flash('ok')): ?>
        <div class="flash flash-success"><?= htmlspecialchars($m) ?></div>
    <?php endif; ?>
    
    <?php if ($m = flash('error')): ?>
        <div class="flash flash-error"><?= htmlspecialchars($m) ?></div>
    <?php endif; ?>

    <?php if (empty($borrowed_items)): ?>
        <div class="card" style="text-align: center; padding: 40px;">
            <p style="font-size: 18px; color: #666;">You have no equipment to return at the moment.</p>
            <a href="<?= asset('equipment/index.php') ?>" class="btn" style="margin-top: 20px;">Browse Equipment</a>
        </div>
    <?php else: ?>
        <div class="equipment-inventory-card">
            <div class="inventory-header">
                <h2 class="inventory-title">My Borrowed Equipment</h2>
                <p class="inventory-subtitle">Click return to mark equipment as returned</p>
            </div>

            <div class="equipment-table-wrapper">
                <table class="equipment-table">
                    <thead>
                        <tr>
                            <th style="text-align:left">Equipment Name</th>
                            <th>Type</th>
                            <th>Approved Date</th>
                            <th>Notes</th>
                            <th style="text-align:center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($borrowed_items as $item): ?>
                            <tr>
                                <td>
                                    <div class="equipment-name-cell">
                                        <span class="equipment-icon">📷</span>
                                        <span><?= htmlspecialchars($item['equipment_name']) ?></span>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($item['equipment_type']) ?></td>
                                <td><?= date('Y-m-d H:i', strtotime($item['approved_at'])) ?></td>
                                <td><?= htmlspecialchars($item['notes'] ?? 'N/A') ?></td>
                                <td>
                                    <button type="button" class="btn" style="padding: 8px 16px;" onclick="openReturnModal(<?= $item['id'] ?>, '<?= htmlspecialchars($item['equipment_name'], ENT_QUOTES) ?>')">Return</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Return Equipment Modal -->
<div id="returnModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Return Equipment</h3>
      <button class="modal-close" onclick="closeModal('returnModal')">&times;</button>
    </div>
    <form id="returnForm" method="post">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <input type="hidden" name="request_id" id="returnRequestId">
      <div class="modal-body">
        <p><strong>Equipment:</strong> <span id="returnEquipmentName"></span></p>
        
        <label>
          Select Return Date <span style="color: #dc2626;">*</span>
          <input type="date" name="return_date" id="returnDate" required min="<?= date('Y-m-d') ?>">
        </label>
        
        <label>
          Select Time Slot <span style="color: #dc2626;">*</span>
          <select name="return_time_slot" id="returnTimeSlot" required>
            <option value="">-- Select Time Slot --</option>
            <option value="10:00-13:00">10:00 AM - 1:00 PM</option>
            <option value="15:00-17:00">3:00 PM - 5:00 PM</option>
          </select>
        </label>
        
        <div style="background: #f0f9ff; border-left: 4px solid #0ea5e9; padding: 12px; margin-top: 16px; border-radius: 4px;">
          <p style="margin: 0; font-size: 14px; color: #0369a1;">
            <strong>📅 Return Time:</strong> Please come to return the equipment during your selected time slot on the chosen date.
          </p>
        </div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn equipment-cencel-btn" onclick="closeModal('returnModal')">Cancel</button>
        <button type="submit" class="btn">Confirm Return</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openReturnModal(requestId, equipmentName) {
    document.getElementById('returnRequestId').value = requestId;
    document.getElementById('returnEquipmentName').textContent = equipmentName;
    document.getElementById('returnDate').value = '';
    document.getElementById('returnTimeSlot').value = '';
    document.getElementById('returnModal').style.display = 'block';
  }
  
  function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
  }
  
  window.onclick = function (event) {
    if (event.target.classList.contains('modal')) {
      event.target.style.display = 'none';
    }
  }
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

