<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/../core/utils.php';
require_once __DIR__ . '/../core/auth.php';

require_login();

if (!is_member()) {
    header('Location: ' . asset('announcement/index.php'));
    exit;
}

$user_id = current_user()['id'];
$error = null;
$success = null;

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    
    $package_type = $_POST['package_type'] ?? '';
    $booking_date = $_POST['booking_date'] ?? '';
    $time_slot = $_POST['time_slot'] ?? '';
    $number_of_people = (int)($_POST['number_of_people'] ?? 1);
    $contact_phone = trim($_POST['contact_phone'] ?? '');
    $special_requests = trim($_POST['special_requests'] ?? '');
    
    // Validation
    if (!in_array($package_type, ['A', 'B', 'C', 'D'])) {
        $error = 'Invalid package selected.';
    } elseif (empty($booking_date)) {
        $error = 'Please select a booking date.';
    } elseif (empty($time_slot)) {
        $error = 'Please select a time slot.';
    } elseif ($number_of_people < 1) {
        $error = 'Number of people must be at least 1.';
    } elseif (!empty($contact_phone) && strlen($contact_phone) < 10) {
        $error = 'Please enter a valid phone number.';
    } else {
        // Check if date columns exist
        try {
            $stmt = $pdo->prepare("SHOW TABLES LIKE 'package_bookings'");
            $stmt->execute();
            $table_exists = $stmt->fetch();
            
            if ($table_exists) {
                // Insert booking
                $stmt = $pdo->prepare("INSERT INTO package_bookings (user_id, package_type, booking_date, time_slot, number_of_people, contact_phone, special_requests) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$user_id, $package_type, $booking_date, $time_slot, $number_of_people, $contact_phone ?: null, $special_requests ?: null]);
                
                audit($pdo, $user_id, 'package.booking', "Package $package_type - Date: $booking_date");
                flash('ok', 'Package booking submitted successfully! We will confirm your booking soon.');
                header('Location: ' . asset('announcement/index.php'));
                exit;
            } else {
                $error = 'Booking system is not available. Please contact admin.';
            }
        } catch (Exception $e) {
            $error = 'Failed to submit booking. Please try again.';
        }
    }
}

// Get package type from URL
$package_type = $_GET['package'] ?? '';
if (!in_array($package_type, ['A', 'B', 'C', 'D'])) {
    header('Location: ' . asset('announcement/index.php'));
    exit;
}

// Package details
$packages = [
    'A' => ['name' => 'Package A', 'price' => 'RM80', 'description' => '1 Graduate Pose<br>Only the graduate'],
    'B' => ['name' => 'Package B', 'price' => 'RM100', 'description' => '2 Family Pose<br>For 2-9 persons only'],
    'C' => ['name' => 'Package C', 'price' => 'RM120', 'description' => '1 Graduate Pose<br>1 Family Pose<br>For 2-9 persons only'],
    'D' => ['name' => 'Package D', 'price' => 'RM140', 'description' => '1 Graduate Pose<br>2 Family Pose<br>For 2-9 persons only']
];

$package = $packages[$package_type];
?>

<div class="equipment-page">
    <div class="equipment-header">
        <div class="equipment-title-section">
            <h1 class="equipment-title">Book Photo Package</h1>
            <p class="equipment-subtitle">Reserve your slot for UTM Convocation-69 Studio Photo Session</p>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="flash flash-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="flash flash-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div style="text-align: center; margin-bottom: 24px;">
            <h2 style="color: #8B0000; margin-bottom: 8px;"><?= htmlspecialchars($package['name']) ?></h2>
            <p style="font-size: 24px; font-weight: bold; color: #8B0000; margin-bottom: 8px;"><?= htmlspecialchars($package['price']) ?></p>
            <p style="color: #666;"><?= $package['description'] ?></p>
        </div>

        <form method="post">
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="package_type" value="<?= htmlspecialchars($package_type) ?>">

            <label>
                Booking Date <span style="color: #dc2626;">*</span>
                <input type="date" name="booking_date" value="<?= htmlspecialchars($_POST['booking_date'] ?? '') ?>" required min="<?= date('Y-m-d') ?>">
            </label>

            <label>
                Time Slot <span style="color: #dc2626;">*</span>
                <select name="time_slot" required>
                    <option value="">-- Select Time Slot --</option>
                    <option value="10:00-13:00" <?= ($_POST['time_slot'] ?? '') === '10:00-13:00' ? 'selected' : '' ?>>10:00 AM - 1:00 PM</option>
                    <option value="15:00-17:00" <?= ($_POST['time_slot'] ?? '') === '15:00-17:00' ? 'selected' : '' ?>>3:00 PM - 5:00 PM</option>
                </select>
            </label>

            <label>
                Number of People <span style="color: #dc2626;">*</span>
                <input type="number" name="number_of_people" value="<?= htmlspecialchars($_POST['number_of_people'] ?? '1') ?>" min="1" max="9" required>
                <small style="color: #666;">Maximum 9 people per session</small>
            </label>

            <label>
                Contact Phone
                <input type="tel" name="contact_phone" value="<?= htmlspecialchars($_POST['contact_phone'] ?? current_user()['phone'] ?? '') ?>" placeholder="e.g., 012-3456789">
            </label>

            <label>
                Special Requests (Optional)
                <textarea name="special_requests" rows="3" placeholder="Any special requests or notes..."><?= htmlspecialchars($_POST['special_requests'] ?? '') ?></textarea>
            </label>

            <div style="background: #f0f9ff; border-left: 4px solid #0ea5e9; padding: 12px; margin: 16px 0; border-radius: 4px;">
                <p style="margin: 0; font-size: 14px; color: #0369a1;">
                    <strong>📍 Location:</strong> Student Union Building, SUB (next to CIMB)<br>
                    <strong>📅 Session Time:</strong> Please arrive during your selected time slot<br>
                    <strong>💳 Payment:</strong> Payment can be made on-site during your session
                </p>
            </div>

            <div style="display: flex; gap: 12px; margin-top: 24px;">
                <a href="<?= asset('announcement/index.php') ?>" class="btn equipment-cencel-btn" style="flex: 1; text-align: center;">Cancel</a>
                <button type="submit" class="btn" style="flex: 1;">Confirm Booking</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

