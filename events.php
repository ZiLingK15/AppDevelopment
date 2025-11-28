<?php 
require_once __DIR__.'/../includes/header.php';
require_once __DIR__.'/../config/db.php';
require_once __DIR__.'/../core/csrf.php';
require_once __DIR__.'/../core/utils.php';
require_once __DIR__.'/../core/auth.php';
require_admin();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $venue = trim($_POST['venue'] ?? '');
    $event_date = $_POST['event_date'] ?? null;
    $description = trim($_POST['description'] ?? '');
    
    if (empty($title)) {
        flash('error', 'Event title is required.');
    } else {
        try {
            if ($id > 0) {
                // Update existing event
                $stmt = $pdo->prepare("UPDATE events SET title=?, venue=?, event_date=?, description=? WHERE id=?");
                $stmt->execute([$title, $venue ?: null, $event_date ?: null, $description ?: null, $id]);
                flash('ok', 'Event updated successfully.');
            } else {
                // Create new event
                $stmt = $pdo->prepare("INSERT INTO events (title, venue, event_date, description, created_by) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$title, $venue ?: null, $event_date ?: null, $description ?: null, current_user()['id']]);
                flash('ok', 'Event created successfully.');
            }
            header('Location: ' . asset('admin/events.php'));
            exit;
        } catch (Exception $e) {
            flash('error', 'Failed to save event: ' . $e->getMessage());
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM events WHERE id=?");
        $stmt->execute([$id]);
        flash('ok', 'Event deleted successfully.');
        header('Location: ' . asset('admin/events.php'));
        exit;
    } catch (Exception $e) {
        flash('error', 'Failed to delete event.');
    }
}

// Fetch events
$events = $pdo->query("SELECT e.*, u.name as creator_name FROM events e LEFT JOIN users u ON u.id = e.created_by ORDER BY e.event_date DESC, e.created_at DESC")->fetchAll();

// Get event to edit
$edit_event = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id=?");
    $stmt->execute([$edit_id]);
    $edit_event = $stmt->fetch();
}
?>

<div class="container">
    <h2>Programs & Events - Admin</h2>
    
    <?php if ($m = flash('ok')): ?>
        <div class="flash flash-success"><?= htmlspecialchars($m) ?></div>
    <?php endif; ?>
    
    <?php if ($m = flash('error')): ?>
        <div class="flash flash-error"><?= htmlspecialchars($m) ?></div>
    <?php endif; ?>

    <!-- Add/Edit Event Form -->
    <div class="card" style="margin-bottom: 24px;">
        <h3><?= $edit_event ? 'Edit' : 'Add' ?> Event</h3>
        <form method="post">
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <?php if ($edit_event): ?>
                <input type="hidden" name="id" value="<?= $edit_event['id'] ?>">
            <?php endif; ?>
            
            <label>Event Title <span style="color: #dc2626;">*</span></label>
            <input type="text" name="title" value="<?= htmlspecialchars($edit_event['title'] ?? '') ?>" required style="width:100%; padding:8px; margin-bottom:12px;">
            
            <label>Venue</label>
            <input type="text" name="venue" value="<?= htmlspecialchars($edit_event['venue'] ?? '') ?>" style="width:100%; padding:8px; margin-bottom:12px;">
            
            <label>Event Date</label>
            <input type="date" name="event_date" value="<?= $edit_event['event_date'] ?? '' ?>" style="width:100%; padding:8px; margin-bottom:12px;">
            
            <label>Description</label>
            <textarea name="description" rows="4" style="width:100%; padding:8px; margin-bottom:12px;"><?= htmlspecialchars($edit_event['description'] ?? '') ?></textarea>
            
            <button type="submit" class="btn"><?= $edit_event ? 'Update' : 'Add' ?> Event</button>
            <?php if ($edit_event): ?>
                <a href="<?= asset('admin/events.php') ?>" class="btn equipment-cencel-btn">Cancel</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="equipment-table-wrapper" style="margin-top:24px;">
        <table class="equipment-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Event Title</th>
                    <th>Venue</th>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Created By</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($events)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 20px;">No events found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($events as $event): ?>
                    <tr>
                        <td><?= $event['id'] ?></td>
                        <td><?= htmlspecialchars($event['title']) ?></td>
                        <td><?= htmlspecialchars($event['venue'] ?? 'N/A') ?></td>
                        <td><?= $event['event_date'] ? date('d/m/Y', strtotime($event['event_date'])) : 'N/A' ?></td>
                        <td><?= htmlspecialchars(substr($event['description'] ?? '', 0, 50)) ?><?= strlen($event['description'] ?? '') > 50 ? '...' : '' ?></td>
                        <td><?= htmlspecialchars($event['creator_name'] ?? 'Unknown') ?></td>
                        <td>
                            <a href="?edit=<?= $event['id'] ?>" class="btn btn-small">Edit</a>
                            <a href="?delete=<?= $event['id'] ?>" class="btn btn-small btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this event?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__.'/../includes/footer.php'; ?>
