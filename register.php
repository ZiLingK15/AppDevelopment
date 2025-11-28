<?php require_once __DIR__.'/../includes/header.php'; require_login(); require_once __DIR__.'/../config/db.php';
$id=(int)($_GET['id']??0);
$pdo->prepare("INSERT IGNORE INTO event_registrations(event_id,user_id) VALUES(?,?)")->execute([$id,current_user()['id']]);
audit($pdo,current_user()['id'],'event.register',"event#$id");
echo '<div class="card">Registered! See you there.</div>';
require_once __DIR__.'/../includes/footer.php';
