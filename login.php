<?php 
require_once __DIR__.'/../config/db.php'; 
require_once __DIR__.'/../core/csrf.php'; 
require_once __DIR__.'/../core/auth.php';
require_once __DIR__.'/../core/utils.php';
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Login - MyKFK</title>
  <link rel="stylesheet" href="<?=asset('assets/style.css')?>"/>
</head>
<body class="login-page">
<header class="topbar topbar-login">
  <div class="header-logos">
    <?php if(file_exists(__DIR__.'/../assets/utm-logo.png')): ?>
      <img src="<?=asset('assets/utm-logo.png')?>" alt="UTM" class="utm-logo"/>
    <?php endif; ?>
    <img src="<?=asset('assets/myKFK_Logo.png')?>" alt="KFK" class="kfk-logo"/>
  </div>
  <nav class="header-nav">
    <a href="<?=asset('index.php')?>" class="nav-link nav-link-login">HOME</a>
    <a href="<?=asset('about.php')?>" class="nav-link nav-link-login">ABOUT US</a>
    <a href="<?=asset('announcement/index.php')?>" class="nav-link nav-link-login">ANNOUNCEMENT</a>
    <a href="<?=asset('equipment/index.php')?>" class="nav-link nav-link-login">CLUB MANAGEMENT</a>
  </nav>
  <div class="header-user">
    <a href="<?=asset('auth/login.php')?>" class="login-btn login-btn-header">
      <svg class="icon-user" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M8 8C9.65685 8 11 6.65685 11 5C11 3.34315 9.65685 2 8 2C6.34315 2 5 3.34315 5 5C5 6.65685 6.34315 8 8 8Z" fill="#4b5563"/>
        <path d="M8 9C5.23858 9 3 11.2386 3 14H13C13 11.2386 10.7614 9 8 9Z" fill="#4b5563"/>
      </svg>
      <span>Login</span>
    </a>
  </div>
</header>

<div class="login-container">
  <?php if(file_exists(__DIR__.'/../assets/utm-logo.png')): ?>
    <div class="login-logos">
      <img src="<?=asset('assets/utm-logo.png')?>" alt="UTM" class="login-utm-logo"/>
      <img src="<?=asset('assets/myKFK_Logo.png')?>" alt="KFK" class="login-kfk-logo"/>
    </div>
  <?php else: ?>
    <div class="login-logos">
      <img src="<?=asset('assets/myKFK_Logo.png')?>" alt="KFK" class="login-kfk-logo"/>
    </div>
  <?php endif; ?>
  
  <h1 class="login-title">Welcome to MyKFK</h1>
  <p class="login-subtitle">Log in with your UTM ID</p>
  
 <?php if($m = flash('ok')): ?>
  <div class="flash flash-success"><?= $m ?></div>
<?php endif; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $login_as = $_POST['login_as'] ?? 'member';

  $st = $pdo->prepare("SELECT * FROM users WHERE utm_id = ?");
  $st->execute([$_POST['utm_id']]);
  $u = $st->fetch();

  if ($u && password_verify($_POST['password'], $u['password_hash'])) {

    // If logging in as admin, ensure the user really is admin
    if ($login_as === 'admin') {
      if ($u['role'] !== 'admin') {
        echo '<div class="flash flash-error"> You are not an admin.</div>';
        audit($pdo, $u['id'], 'failed admin login', "UTM_ID=".$u['utm_id']);
        return;
      }
    }

    // If logging in as member, ensure the user is NOT admin-only
    if ($login_as === 'member' && $u['role'] === 'admin') {
      echo '<div class="flash flash-error"> Admins must log in using the Admin option.</div>';
      audit($pdo, $u['id'], 'failed member login (admin tried member log)', "UTM_ID=".$u['utm_id']);
      return;
    }

    // If passed all checks → success
    $_SESSION['user'] = $u;
    audit($pdo, $u['id'], "login ($login_as)", "UTM_ID=".$u['utm_id']);

    if ($u['role'] === 'admin') {
        header('Location: ' . asset('admin/dashboard.php'));
    } else {
        header('Location: ' . asset('index.php'));
    }
    exit;


  } else {
    echo '<div class="flash flash-error"> Invalid UTM ID or password.</div>';
  }
}
?>

  
  <form method="post" class="login-form">
    <input type="hidden" name="csrf" value="<?=csrf_token()?>">
    <div class="form-group">
      <label for="utm_id" class="form-label">UTM ID</label>
      <input type="text" id="utm_id" name="utm_id" class="form-input" required>
    </div>
    <div class="form-group">
      <label for="password" class="form-label">Password</label>
      <input type="password" id="password" name="password" class="form-input" required>
    </div>
    <div class="form-group">
      <label for="login_as" class="form-label">Login as</label>
      <select id="login_as" name="login_as" class="form-input">
        <option value="member">Member</option>
        <option value="admin">Admin</option>
      </select>
    </div>
    <div class="form-footer">
      <a href="<?=asset('auth/forgot.php')?>" class="forgot-link">Forgot your password?</a>
      <button type="submit" class="login-submit-btn">Login</button>
    </div>
  </form>
</div>
</body>
</html>
