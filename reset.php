<?php
require_once __DIR__.'/../includes/header.php';
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../core/csrf.php';

// Set timezone im just set using KL
date_default_timezone_set('Asia/Kuala_Lumpur');

if (!isset($_GET['token'])) {
    echo "<div class='flash' style='background:#7f1d1d;color:#fecaca'>No token provided.</div>";
    exit;
}

$token = $_GET['token'];

// Check token exists and is not expired
$stmt = $pdo->prepare("SELECT user_id, expires_at FROM password_resets WHERE token=?");
$stmt->execute([$token]);
$reset = $stmt->fetch();

if (!$reset) {
    echo "<div class='flash' style='background:#7f1d1d;color:#fecaca'>Invalid token.</div>";
    exit;
}

// Extra check for expiration
$now = new DateTime();
$expires = new DateTime($reset['expires_at']);
if ($now > $expires) {
    echo "<div class='flash' style='background:#7f1d1d;color:#fecaca'>Token expired.</div>";
    exit;
}

// Process new password
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Update user password
    $pdo->prepare("UPDATE users SET password_hash=? WHERE id=?")
        ->execute([$newPassword, $reset['user_id']]);

    // Delete token
    $pdo->prepare("DELETE FROM password_resets WHERE token=?")
        ->execute([$token]);

    echo "<div class='flash' style='background:#15803d;color:#d1fae5'>Password reset successfully!</div>";
    exit;
}
?>

<h2>Reset Your Password</h2>

<form class="card" method="post">
    <input type="hidden" name="csrf" value="<?=csrf_token()?>">
    <label>New Password<input type="password" name="password" required></label>
    <button class="btn">Reset Password</button>
</form>

<?php require_once __DIR__.'/../includes/footer.php'; ?>
