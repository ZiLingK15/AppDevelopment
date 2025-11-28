<?php 
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/../core/utils.php';
require_once __DIR__ . '/../core/auth.php';
require_admin();

// Ensure status column exists
try {
    $stmt = $pdo->prepare("SHOW COLUMNS FROM announcements LIKE 'status'");
    $stmt->execute();
    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE announcements ADD COLUMN status ENUM('Draft', 'Published') DEFAULT 'Draft' AFTER updated_at");
    }
} catch (Exception $e) {
    // Column might already exist
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $status = $_POST['status'] ?? 'Draft';
    
    if (empty($title) || empty($body)) {
        flash('error', 'Title and content are required.');
    } else {
        try {
            if ($id > 0) {
                // Update existing announcement
                $stmt = $pdo->prepare("UPDATE announcements SET title=?, body=?, status=?, updated_at=NOW() WHERE id=?");
                $stmt->execute([$title, $body, $status, $id]);
                flash('ok', 'Announcement updated successfully.');
            } else {
                // Create new announcement
                $stmt = $pdo->prepare("INSERT INTO announcements (title, body, author_id, status) VALUES (?, ?, ?, ?)");
                $stmt->execute([$title, $body, current_user()['id'], $status]);
                flash('ok', 'Announcement created successfully.');
            }
            header('Location: ' . asset('admin/announcement.php'));
            exit;
        } catch (Exception $e) {
            flash('error', 'Failed to save announcement: ' . $e->getMessage());
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM announcements WHERE id=?");
        $stmt->execute([$id]);
        flash('ok', 'Announcement deleted successfully.');
        header('Location: ' . asset('admin/announcement.php'));
        exit;
    } catch (Exception $e) {
        flash('error', 'Failed to delete announcement.');
    }
}

// Fetch announcements
$announcements = $pdo->query("
    SELECT a.*, u.name as author_name 
    FROM announcements a 
    LEFT JOIN users u ON u.id = a.author_id 
    ORDER BY a.created_at DESC
")->fetchAll();

// Get announcement to edit
$edit_announcement = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM announcements WHERE id=?");
    $stmt->execute([$edit_id]);
    $edit_announcement = $stmt->fetch();
}
?>

<div class="container">
    <h2>Announcement Management</h2>
    <p>Create, edit, and publish announcements.</p>

    <?php if ($m = flash('ok')): ?>
        <div class="flash flash-success"><?= htmlspecialchars($m) ?></div>
    <?php endif; ?>
    
    <?php if ($m = flash('error')): ?>
        <div class="flash flash-error"><?= htmlspecialchars($m) ?></div>
    <?php endif; ?>

    <h3><?= $edit_announcement ? 'Edit' : 'Create' ?> Announcement</h3>
    <form method="post" class="card">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <?php if ($edit_announcement): ?>
            <input type="hidden" name="id" value="<?= $edit_announcement['id'] ?>">
        <?php endif; ?>
        
        <label>Title:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($edit_announcement['title'] ?? '') ?>" required style="width:100%;"><br><br>

        <label>Content:</label>
        <textarea name="body" rows="5" required style="width:100%;"><?= htmlspecialchars($edit_announcement['body'] ?? '') ?></textarea><br><br>

        <label>Status:</label>
        <select name="status" style="width:100%; padding:8px;">
            <option value="Draft" <?= ($edit_announcement['status'] ?? 'Draft') === 'Draft' ? 'selected' : '' ?>>Draft</option>
            <option value="Published" <?= ($edit_announcement['status'] ?? '') === 'Published' ? 'selected' : '' ?>>Published</option>
        </select><br><br>

        <button type="submit" class="btn"><?= $edit_announcement ? 'Update' : 'Create' ?> Announcement</button>
        <?php if ($edit_announcement): ?>
            <a href="<?= asset('admin/announcement.php') ?>" class="btn equipment-cencel-btn">Cancel</a>
        <?php endif; ?>
    </form>

    <hr>

    <h3>All Announcements</h3>
    <table class="equipment-table" style="margin-top: 20px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($announcements)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">No announcements yet.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($announcements as $ann): ?>
                <tr>
                    <td><?= $ann['id'] ?></td>
                    <td><?= htmlspecialchars($ann['title']) ?></td>
                    <td><?= htmlspecialchars($ann['author_name'] ?? 'Unknown') ?></td>
                    <td>
                        <span class="availability-badge availability-<?= strtolower($ann['status'] ?? 'Draft') ?>">
                            <?= htmlspecialchars($ann['status'] ?? 'Draft') ?>
                        </span>
                    </td>
                    <td><?= date('Y-m-d H:i', strtotime($ann['created_at'])) ?></td>
                    <td>
                        <a href="?edit=<?= $ann['id'] ?>" class="btn btn-small">Edit</a>
                        <a href="?delete=<?= $ann['id'] ?>" class="btn btn-small btn-danger" 
                           onclick="return confirm('Are you sure you want to delete this announcement?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
