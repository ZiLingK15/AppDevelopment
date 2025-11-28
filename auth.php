<?php // core/auth.php
if (session_status() === PHP_SESSION_NONE) session_start();

function current_user() { return $_SESSION['user'] ?? null; }
function is_admin() { return (current_user()['role'] ?? '') === 'admin'; }

function is_member() { return (current_user()['role'] ?? '') === 'member'; }
function require_login() {
  if (!current_user()) { header('Location: /auth/login.php'); exit; }
}
function require_admin() {
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        header('Location: ' . asset('auth/login.php'));
        exit;
    }
}

function require_member() {
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'member') {
        header('Location: ' . asset('auth/login.php'));
        exit;
    }
}

