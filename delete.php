<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../core/utils.php';
require_once __DIR__.'/../core/auth.php';

require_admin();

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    flash('ok', 'Invalid equipment ID.');
    header('Location: ' . asset('admin/equipment.php'));
    exit;
}

// Find equipment name for audit log
$stmt = $pdo->prepare("SELECT name FROM equipment WHERE id = ?");
$stmt->execute([$id]);
$eq = $stmt->fetch();

if ($eq) {
    // If you have foreign key constraints with borrow_requests etc,
    // you may need to delete/update those first.
    $del = $pdo->prepare("DELETE FROM equipment WHERE id = ?");
    $del->execute([$id]);

    audit($pdo, current_user()['id'], 'equipment.delete', $eq['name']);
    flash('ok', 'Equipment deleted successfully.');
} else {
    flash('ok', 'Equipment not found.');
}

header('Location: ' . asset('admin/equipment.php'));
exit;