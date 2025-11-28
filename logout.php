<?php
// auth/logout.php
require_once __DIR__.'/../core/auth.php';
require_once __DIR__.'/../core/utils.php';

// record audit if user is logged in
$user = current_user();
if ($user) {
	// $pdo is provided by core/utils.php (which requires config/db.php)
	try {
		audit($pdo, $user['id'], 'logout', "UTM_ID=" . ($user['utm_id'] ?? ''));
	} catch (Exception $e) {
		// ignore audit failures for logout
	}
}

// Clear session and destroy cookie
$_SESSION = [];
if (ini_get('session.use_cookies')) {
	$params = session_get_cookie_params();
	setcookie(session_name(), '', time() - 42000,
		$params['path'] ?? '/',
		$params['domain'] ?? '',
		$params['secure'] ?? false,
		$params['httponly'] ?? true
	);
}
session_destroy();

// redirect to login page
header('Location: ' . asset('auth/login.php'));
exit;
