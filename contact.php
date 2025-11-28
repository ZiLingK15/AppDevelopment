<?php 
require_once __DIR__.'/includes/header.php'; 
require_once __DIR__.'/core/csrf.php';
require_once __DIR__.'/config/db.php';
require_once __DIR__.'/core/utils.php';

if($_SERVER['REQUEST_METHOD']==='POST'){ 
    csrf_check(); 
    
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($email) || empty($message)) {
        flash('error', 'Please fill in all fields.');
    } else {
        try {
            // Check if contact_messages table exists, create if not
            $stmt = $pdo->query("SHOW TABLES LIKE 'contact_messages'");
            if ($stmt->rowCount() == 0) {
                $pdo->exec("CREATE TABLE contact_messages (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    email VARCHAR(160) NOT NULL,
                    message TEXT NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )");
            }
            
            // Insert contact message
            $stmt = $pdo->prepare("INSERT INTO contact_messages (email, message) VALUES (?, ?)");
            $stmt->execute([$email, $message]);
            
            flash('ok', 'Message sent successfully! We will get back to you soon.');
            header('Location:'.asset('contact.php')); 
            exit;
        } catch (Exception $e) {
            flash('error', 'Failed to send message. Please try again.');
        }
    }
}
?>
<h2>Contact KFK</h2>
<?php if($m=flash('ok')): ?><div class="flash flash-success"><?=htmlspecialchars($m)?></div><?php endif; ?>
<?php if($m=flash('error')): ?><div class="flash flash-error"><?=htmlspecialchars($m)?></div><?php endif; ?>
<form class="card" method="post">
  <input type="hidden" name="csrf" value="<?=csrf_token()?>">
  <label>Your email<input type="email" name="email" required></label>
  <label>Message<textarea name="message" required></textarea></label>
  <button class="btn">Send</button>
</form>
<?php require_once __DIR__.'/includes/footer.php'; ?>
