<?php require_admin(); require_once __DIR__.'/config/db.php';
$type = ($_GET['type'] ?? 'members');
header('Content-Type: text/csv'); header("Content-Disposition: attachment; filename=$type.csv");
$out=fopen('php://output','w');
if($type==='equipment'){
  fputcsv($out,['id','name','type','qty','condition','status']);
  foreach($pdo->query("SELECT id,name,type,qty,condition_label,status FROM equipment") as $r){ fputcsv($out,$r); }
} else {
  fputcsv($out,['id','utm_id','name','email','phone','role','created_at']);
  foreach($pdo->query("SELECT id,utm_id,name,email,phone,role,created_at FROM users") as $r){ fputcsv($out,$r); }
}
fclose($out); exit;
