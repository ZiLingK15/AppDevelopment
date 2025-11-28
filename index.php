<?php require_once __DIR__.'/../includes/header.php'; require_once __DIR__.'/../config/db.php'; ?>
<h2>Programs & Events</h2>
<?php if(is_admin()): ?><a class="btn" href="create.php">+ Add Event</a><?php endif;?>
<div class="row row-2">
<?php foreach($pdo->query("SELECT * FROM events ORDER BY event_date DESC") as $e): ?>
  <div class="card">
    <h3><?=htmlspecialchars($e['title'])?></h3>
    <p><b>Venue:</b> <?=$e['venue']?> &nbsp; <b>Date:</b> <?=$e['event_date']?></p>
    <p><?=nl2br(htmlspecialchars($e['description']))?></p>
    <a class="btn" href="register.php?id=<?=$e['id']?>">Register</a>
  </div>
<?php endforeach; ?>
</div>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
