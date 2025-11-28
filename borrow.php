<?php 
require_once __DIR__.'/../includes/header.php'; 
require_login(); 
require_once __DIR__.'/../config/db.php'; 
require_once __DIR__.'/../core/csrf.php';
require_once __DIR__.'/../core/utils.php';
require_once __DIR__.'/../core/auth.php';

if (!is_member()) {
    header('Location: ' . asset('equipment/index.php'));
    exit;
}

$id=(int)($_POST['equipment_id'] ?? $_GET['id'] ?? 0);
$eq=$pdo->prepare("SELECT * FROM equipment WHERE id=?"); 
$eq->execute([$id]); 
$eq=$eq->fetch();
if(!$eq){
    flash('error', 'Equipment not found.'); 
    header('Location:'.asset('equipment/index.php')); 
    exit;
}

if($_SERVER['REQUEST_METHOD']==='POST'){ 
    csrf_check();
    
    $borrow_date = $_POST['borrow_date'] ?? null;
    $borrow_time_slot = $_POST['borrow_time_slot'] ?? null;
    $notes = $_POST['notes'] ?? '';
    
    // Combine date and time slot info into notes if date fields don't exist
    $notes_with_date = $notes;
    if ($borrow_date && $borrow_time_slot) {
        $time_display = $borrow_time_slot === '10:00-13:00' ? '10:00 AM - 1:00 PM' : '3:00 PM - 5:00 PM';
        $notes_with_date = "Collection Date: " . date('F j, Y', strtotime($borrow_date)) . "\n";
        $notes_with_date .= "Collection Time: " . $time_display . "\n";
        if ($notes) {
            $notes_with_date .= "\nAdditional Notes:\n" . $notes;
        }
    }
    
    // Check if date columns exist, if not, just use notes
    try {
        $stmt = $pdo->prepare("SHOW COLUMNS FROM borrow_requests LIKE 'borrow_date'");
        $stmt->execute();
        $has_date_columns = $stmt->fetch();
        
        if ($has_date_columns) {
            // Use date columns
            $pdo->prepare("INSERT INTO borrow_requests(equipment_id, requester_id, notes, borrow_date, borrow_time_slot) VALUES(?,?,?,?,?)")
                ->execute([$id, current_user()['id'], $notes, $borrow_date, $borrow_time_slot]);
        } else {
            // Fallback to notes only
            $pdo->prepare("INSERT INTO borrow_requests(equipment_id, requester_id, notes) VALUES(?,?,?)")
                ->execute([$id, current_user()['id'], $notes_with_date]);
        }
    } catch (Exception $e) {
        // Fallback to notes only
        $pdo->prepare("INSERT INTO borrow_requests(equipment_id, requester_id, notes) VALUES(?,?,?)")
            ->execute([$id, current_user()['id'], $notes_with_date]);
    }
    
    audit($pdo, current_user()['id'], 'borrow.request', "eq#$id");
    flash('ok', 'Your borrow request has been submitted successfully! The admin will review your request and notify you once it\'s approved.'); 
    header('Location:'.asset('equipment/index.php')); 
    exit;
}

// If GET request, redirect to equipment page (should use modal)
header('Location:'.asset('equipment/index.php')); 
exit;
?>
