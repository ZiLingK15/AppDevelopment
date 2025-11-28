<?php
require_once __DIR__.'/../includes/header.php';
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../core/csrf.php';

// Set PHP timezone to match MySQL if  no will got token problem
date_default_timezone_set('Asia/Kuala_Lumpur');

?>

<h2>Reset Password</h2>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    
    // Find user by UTM ID
    $st = $pdo->prepare("SELECT id FROM users WHERE utm_id=?");
    $st->execute([$_POST['utm_id']]);
    $u = $st->fetch();

    if ($u) {
        // Generate secure token
        $token = bin2hex(random_bytes(16));
        $exp = (new DateTime('+30 minutes'))->format('Y-m-d H:i:s');

        // Insert token into password_resets table
        $pdo->prepare("INSERT INTO password_resets(user_id, token, expires_at) VALUES (?, ?, ?)")
            ->execute([$u['id'], $token, $exp]);

        // Full URL for localhost testing
        $fullUrl = "http://".$_SERVER['HTTP_HOST']."/KFKproject/auth/reset.php?token=$token";

        echo "<div class='card'>Reset link (MVP, click to test): <a href='$fullUrl'>$fullUrl</a></div>";

    } else {
        echo "<div class='flash' style='background:#7f1d1d;color:#fecaca'>UTM ID not found</div>";
    }
}
?>

<form class="card" method="post">
    <input type="hidden" name="csrf" value="<?=csrf_token()?>">
    <label>UTM ID<input name="utm_id" required></label>
    <button class="btn">Send reset link</button>
</form>

<?php require_once __DIR__.'/../includes/footer.php'; ?>
