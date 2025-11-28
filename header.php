<?php // includes/header.php
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/utils.php';
?><!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>MyKFK</title>
  <link rel="stylesheet" href="<?= asset('assets/style.css') ?>" />
</head>

<body>
  <header class="topbar">
    <div class="header-logos">
      <img src="<?= asset('assets/myKFK_Logo.png') ?>" alt="MyKFK" class="kfk-logo" />
    </div>
    <nav class="header-nav">
      <nav class="navbar">
        <!--member (can view equipment)-->
        <?php if (is_member()): ?>
          <a href="<?= asset('index.php') ?>"
            class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['REQUEST_URI'], '/announcement') === false && strpos($_SERVER['REQUEST_URI'], '/equipment') === false && empty($_SERVER['QUERY_STRING'])) ? 'active' : ''; ?>">HOME</a>

          <a href="<?= asset('about.php') ?>"
            class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/about') !== false) ? 'active' : ''; ?>">ABOUT US</a>

          <a href="<?= asset('announcement/index.php') ?>"
            class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/announcement') !== false) ? 'active' : ''; ?>">ANNOUNCEMENT</a>

          <a href="<?= asset('equipment/index.php') ?>"
            class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/equipment') !== false) ? 'active' : ''; ?>">CLUB
            MANAGEMENT</a>

          <!--admin-->
        <?php elseif (is_admin()): ?>
          <a href="<?= asset('admin/dashboard.php') ?>"
            class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/dashboard') !== false) ? 'active' : ''; ?>">DASHBOARD</a>

          <a href="<?= asset('admin/members.php') ?>"
            class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/members') !== false) ? 'active' : ''; ?>">MEMBERS</a>

          <a href="<?= asset('admin/equipment.php') ?>"
            class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/equipment') !== false) ? 'active' : ''; ?>">EQUIPMENT</a>

          <a href="<?= asset('admin/announcement.php') ?>"
            class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/announcement') !== false) ? 'active' : ''; ?>">ANNOUNCEMENT</a>

          <a href="<?= asset('admin/events.php') ?>"
            class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/events') !== false) ? 'active' : ''; ?>">EVENTS</a>

        <?php else: ?>
          <!--general user (cannot view equipment)-->
          <a href="<?= asset('index.php') ?>"
            class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['REQUEST_URI'], '/announcement') === false && strpos($_SERVER['REQUEST_URI'], '/equipment') === false && empty($_SERVER['QUERY_STRING'])) ? 'active' : ''; ?>">HOME</a>

          <a href="<?= asset('about.php') ?>"
            class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/about') !== false) ? 'active' : ''; ?>">ABOUT US</a>

          <a href="<?= asset('announcement/index.php') ?>"
            class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/announcement') !== false) ? 'active' : ''; ?>">ANNOUNCEMENT</a>

          <a href="<?= asset('equipment/index.php') ?>"
            class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/equipment') !== false) ? 'active' : ''; ?>">CLUB
            MANAGEMENT</a>
        <?php endif; ?>
      </nav>
    </nav>


    <?php if (current_user()): ?>
      <?php $user = current_user(); ?>
      <div class="header-user user-dropdown">
        <button id="userDropdownBtn" class="login-btn dropdown-toggle" type="button" aria-haspopup="true"
          aria-expanded="false">
          <svg class="icon-user" width="16" height="16" viewBox="0 0 16 16" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path
              d="M8 8C9.65685 8 11 6.65685 11 5C11 3.34315 9.65685 2 8 2C6.34315 2 5 3.34315 5 5C5 6.65685 6.34315 8 8 8Z"
              fill="#4b5563" />
            <path d="M8 9C5.23858 9 3 11.2386 3 14H13C13 11.2386 10.7614 9 8 9Z" fill="#4b5563" />
          </svg>
          <span><?= htmlspecialchars($user['name'] ?? $user['utm_id']) ?></span>
          <span class="caret">▾</span>
        </button>
        <div id="userDropdownMenu" class="dropdown-menu" role="menu" aria-labelledby="userDropdownBtn">
          <a class="dropdown-item" href="<?= asset('profile.php') ?>">Profile</a>
          <a class="dropdown-item" href="<?= asset('auth/logout.php') ?>">Logout</a>
        </div>
      </div>
    <?php else: ?>
      <a href="<?= asset('auth/register.php') ?>" class="registration-btn">
        <span>Register</span>
      </a>
      <div class="header-user">
        <a href="<?= asset('auth/login.php') ?>" class="login-btn">
          <svg class="icon-user" width="16" height="16" viewBox="0 0 16 16" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path
              d="M8 8C9.65685 8 11 6.65685 11 5C11 3.34315 9.65685 2 8 2C6.34315 2 5 3.34315 5 5C5 6.65685 6.34315 8 8 8Z"
              fill="#4b5563" />
            <path d="M8 9C5.23858 9 3 11.2386 3 14H13C13 11.2386 10.7614 9 8 9Z" fill="#4b5563" />
          </svg>
          <span>Login</span>
        </a>
      </div>
    <?php endif; ?>
  </header>

  <div class="header-separator"></div>
  <main class="container">
</body>

<script>
  // Toggle user dropdown menu and close when clicking outside
  document.addEventListener('click', function (e) {
    var btn = document.getElementById('userDropdownBtn');
    var menu = document.getElementById('userDropdownMenu');
    if (!btn || !menu) return;
    if (btn.contains(e.target)) {
      menu.classList.toggle('show');
      btn.setAttribute('aria-expanded', menu.classList.contains('show'));
      return;
    }
    if (!menu.contains(e.target)) {
      menu.classList.remove('show');
      btn.setAttribute('aria-expanded', 'false');
    }
  });
</script>