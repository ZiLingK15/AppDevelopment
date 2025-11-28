<?php 
require_once __DIR__.'/../includes/header.php'; 
require_admin(); 
require_once __DIR__.'/../config/db.php'; 
require_once __DIR__.'/../core/csrf.php';
require_once __DIR__.'/../core/utils.php';
require_once __DIR__.'/../core/auth.php';

if($_SERVER['REQUEST_METHOD']==='POST'){ 
  csrf_check();
  $pdo->prepare("INSERT INTO equipment(name,type,qty,condition_label,status,description,remark) VALUES(?,?,?,?,?,?,?)")
      ->execute([$_POST['name'],$_POST['type'],(int)$_POST['qty'],$_POST['condition_label'],$_POST['status'],$_POST['description'],$_POST['remark']]);
  audit($pdo,current_user()['id'],'equipment.create',$_POST['name']); 
  flash('ok', 'Equipment created successfully.');
  header('Location:'.asset('equipment/index.php')); 
  exit;
} ?>
<h2>Add Equipment</h2>
<form class="card" method="post">
  <input type="hidden" name="csrf" value="<?=csrf_token()?>">
  <label>Name<input name="name" required></label>
  <label>Type<input name="type" required></label>
  <label>Quantity<input type="number" name="qty" min="1" value="1" required></label>
  <label>Condition<select name="condition_label"><option>Excellent</option><option>Good</option><option>Fair</option><option>Poor</option></select></label>
  <label>Status<select name="status"><option>Available</option><option>Borrowed</option><option>Maintenance</option></select></label>
  <label>Description<textarea name="description"></textarea></label>
  <label>Remark<textarea name="remark"></textarea></label>
  <button class="btn">Save</button>
</form>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
