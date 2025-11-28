<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../core/csrf.php';
require_once __DIR__.'/../core/utils.php';
require_once __DIR__.'/../core/auth.php';

require_admin();

$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
if ($id <= 0) {
    flash('ok', 'Invalid equipment ID.');
    header('Location: ' . asset('admin/equipment.php'));
    exit;
}

// ---------- HANDLE POST (update) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $stmt = $pdo->prepare("
        UPDATE equipment 
        SET name = ?, type = ?, qty = ?, condition_label = ?, status = ?, description = ?, remark = ? 
        WHERE id = ?
    ");
    $stmt->execute([
        $_POST['name'],
        $_POST['type'],
        (int)$_POST['qty'],
        $_POST['condition_label'],
        $_POST['status'],
        $_POST['description'],
        $_POST['remark'],
        $id
    ]);

    audit($pdo, current_user()['id'], 'equipment.update', "eq#$id");
    flash('ok', 'Equipment updated successfully.');
    header('Location: ' . asset('admin/equipment.php'));
    exit;
}

// ---------- HANDLE GET (show form) ----------
$stmt = $pdo->prepare("SELECT * FROM equipment WHERE id = ?");
$stmt->execute([$id]);
$equipment = $stmt->fetch();

if (!$equipment) {
    flash('ok', 'Equipment not found.');
    header('Location: ' . asset('admin/equipment.php'));
    exit;
}

require_once __DIR__.'/../includes/header.php';
?>

<div class="container">
    <h2>Edit Equipment</h2>
    <?php if ($m = flash('ok')): ?>
        <div class="flash flash-success"><?= htmlspecialchars($m) ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <input type="hidden" name="id" value="<?= $equipment['id'] ?>">

        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($equipment['name']) ?>" required><br><br>

        <label>Type:</label>
        <input type="text" name="type" value="<?= htmlspecialchars($equipment['type']) ?>"><br><br>

        <label>Quantity:</label>
        <input type="number" name="qty" min="1" value="<?= (int)$equipment['qty'] ?>" required><br><br>

        <label>Condition:</label>
        <select name="condition_label">
            <?php
            $conditions = ['Excellent','Good','Fair','Poor'];
            foreach ($conditions as $c): ?>
                <option value="<?= $c ?>" <?= $equipment['condition_label'] === $c ? 'selected' : '' ?>>
                    <?= $c ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Status (Availability):</label>
        <select name="status">
            <?php
            $statuses = ['Available','Borrowed','Maintenance'];
            foreach ($statuses as $s): ?>
                <option value="<?= $s ?>" <?= $equipment['status'] === $s ? 'selected' : '' ?>>
                    <?= $s ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Description:</label>
        <textarea name="description" rows="3"><?= htmlspecialchars($equipment['description'] ?? '') ?></textarea><br><br>

        <label>Remark:</label>
        <textarea name="remark" rows="3"><?= htmlspecialchars($equipment['remark'] ?? '') ?></textarea><br><br>

        <button type="submit" class="btn">Save</button>
        <a href="<?= asset('admin/equipment.php') ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once __DIR__.'/../includes/footer.php'; ?>