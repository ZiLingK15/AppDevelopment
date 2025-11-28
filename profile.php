<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/csrf.php';
require_once __DIR__ . '/core/utils.php';
require_once __DIR__ . '/core/auth.php';
require_once __DIR__ . '/core/email.php';
require_login();
$u = current_user();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $profile_img_path = $u['profile_img'] ?? null;
    $has_error = false;
    
    // Validate name
    if (empty($name)) {
        flash('error', 'Name is required.');
        $has_error = true;
    } else {
        // Handle profile image upload
        if (isset($_FILES['profile_img']) && $_FILES['profile_img']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['profile_img'];
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $max_size = 5 * 1024 * 1024; // 5MB
            
            if (!in_array($file['type'], $allowed_types)) {
                flash('error', 'Invalid image type. Please upload JPEG, PNG, GIF, or WebP.');
                $has_error = true;
            } elseif ($file['size'] > $max_size) {
                flash('error', 'Image size too large. Maximum size is 5MB.');
                $has_error = true;
            } else {
                // Create uploads directory if it doesn't exist
                $upload_dir = __DIR__ . '/uploads/profiles/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                // Generate unique filename
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                // Fallback to detecting extension from MIME type if pathinfo fails
                if (empty($ext)) {
                    $mime_to_ext = [
                        'image/jpeg' => 'jpg',
                        'image/jpg' => 'jpg',
                        'image/png' => 'png',
                        'image/gif' => 'gif',
                        'image/webp' => 'webp'
                    ];
                    $ext = $mime_to_ext[$file['type']] ?? 'jpg';
                }
                $filename = 'profile_' . $u['id'] . '_' . time() . '.' . $ext;
                $filepath = $upload_dir . $filename;
                
                if (move_uploaded_file($file['tmp_name'], $filepath)) {
                    // Delete old profile image if exists
                    if ($profile_img_path && file_exists(__DIR__ . $profile_img_path)) {
                        @unlink(__DIR__ . $profile_img_path);
                    }
                    $profile_img_path = '/uploads/profiles/' . $filename;
                } else {
                    flash('error', 'Failed to upload image. Please check file permissions or try again.');
                    $has_error = true;
                }
            }
        }
        
        // Update user profile if no errors so far
        if (!$has_error) {
            try {
                // Check if email is already taken by another user
                if (!empty($email)) {
                    // Validate email format if user is a member
                    if (is_member() && !validate_graduate_email($email)) {
                        flash('error', 'Email must be a valid @graduate.utm.my email address.');
                        $has_error = true;
                    } else {
                        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
                        $stmt->execute([$email, $u['id']]);
                        if ($stmt->fetch()) {
                            flash('error', 'Email is already taken by another user.');
                            $has_error = true;
                        }
                    }
                }
                
                // Only proceed with update if no errors
                if (!$has_error) {
                    // Ensure profile_img column exists, create if not
                    $profile_img_column_exists = false;
                    try {
                        $stmt = $pdo->prepare("SHOW COLUMNS FROM users LIKE 'profile_img'");
                        $stmt->execute();
                        $profile_img_column_exists = (bool)$stmt->fetch();
                        
                        if (!$profile_img_column_exists) {
                            // Add the column if it doesn't exist
                            $pdo->exec("ALTER TABLE users ADD COLUMN profile_img VARCHAR(255) NULL AFTER phone");
                            $profile_img_column_exists = true;
                        }
                    } catch (Exception $e) {
                        // If we can't check/add column, log error but continue
                        error_log("Profile image column check failed: " . $e->getMessage());
                    }
                    
                    // Build update query
                    $columns = ['name', 'email', 'phone'];
                    $values = [$name, $email ?: null, $phone ?: null];
                    $placeholders = ['name = ?', 'email = ?', 'phone = ?'];
                    
                    // Include profile_img if column exists (always include it, even if no new image uploaded)
                    // This ensures the existing image path is preserved, or new path is saved
                    if ($profile_img_column_exists) {
                        $columns[] = 'profile_img';
                        $values[] = $profile_img_path; // New path if uploaded, existing path if not
                        $placeholders[] = 'profile_img = ?';
                    }
                    
                    $values[] = $u['id'];
                    $sql = "UPDATE users SET " . implode(', ', $placeholders) . " WHERE id = ?";
                    $stmt = $pdo->prepare($sql);
                    $result = $stmt->execute($values);
                    
                    if ($result) {
                        // Update session with new data
                        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                        $stmt->execute([$u['id']]);
                        $updated_user = $stmt->fetch();
                        if ($updated_user) {
                            $_SESSION['user'] = $updated_user;
                            $u = $updated_user;
                        }
                        
                        audit($pdo, $u['id'], 'profile.update', 'Updated profile information');
                        flash('ok', 'Profile updated successfully.');
                        header('Location: ' . asset('profile.php'));
                        exit;
                    } else {
                        flash('error', 'Failed to update profile. Please try again.');
                    }
                }
            } catch (Exception $e) {
                flash('error', 'Failed to update profile: ' . $e->getMessage());
            }
        }
    }
}

// Refresh user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$u['id']]);
$u = $stmt->fetch();
$_SESSION['user'] = $u;
?>

<div class="profile-body">
  <?php
  if (is_member()) {
    echo "<h2>My Profile - (Member)</h2>";
  } else {
    echo "<h2>My Profile - (Admin)</h2>";
  }
  ?>

  <?php if ($m = flash('ok')): ?>
    <div class="flash flash-success"><?= htmlspecialchars($m) ?></div>
  <?php endif; ?>
  
  <?php if ($m = flash('error')): ?>
    <div class="flash flash-error"><?= htmlspecialchars($m) ?></div>
  <?php endif; ?>

  <form class="card profile-form" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

    <div class="profile-photo">
      <?php 
      $img_src = '/assets/default-avatar.png';
      if (!empty($u['profile_img'])) {
          $img_src = $u['profile_img'];
      }
      ?>
      <img src="<?= asset($img_src) ?>" alt="Profile Photo" id="previewImg">
      <label class="upload-btn">
        Upload Image
        <input type="file" name="profile_img" id="profileImgInput" accept="image/*" hidden>
      </label>
    </div>
    
    <script>
      // Preview image before upload
      document.getElementById('profileImgInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
          };
          reader.readAsDataURL(file);
        }
      });
    </script>

    <label>UTM ID
      <input value="<?= $u['utm_id'] ?>" disabled>
    </label>
    <label>Name
      <input name="name" value="<?= htmlspecialchars($u['name']) ?>" required>
    </label>
    <label>Email
      <input name="email" type="email" value="<?= htmlspecialchars($u['email']) ?>">
    </label>
    <label>Phone
      <input name="phone" value="<?= htmlspecialchars($u['phone']) ?>">
    </label>

    <button class="btn">Save</button>
  </form>
</div>



<?php require_once __DIR__ . '/includes/footer.php'; ?>