<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/functions.php';
$role = $_SESSION['role'] ?? 'bezoeker';
// show the real name, or the username if no name is filled in
$displayName = $_SESSION['name'] ?? '';
if ($displayName === '') $displayName = $_SESSION['username'] ?? '';
// which page are we on? (for the underline in the sidebar)
$current = basename($_SERVER['SCRIPT_NAME']);
$gamePages = ['index.php', 'details.php', 'create.php', 'edit.php'];
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>GameSpark</title>
  <link rel="icon" type="image/png" href="/img/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="page">

  <header class="site-header">
    <img src="/img/logo.png" alt="GameSparkLogo">
  </header>

  <aside class="sidebar">
    <nav class="sidebar-links">
      <a href="/index.php" class="<?= in_array($current, $gamePages) ? 'active' : '' ?>">
        <i class="ti ti-device-gamepad-2" aria-hidden="true"></i> Overzicht
      </a>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="/profile.php" class="<?= $current === 'profile.php' ? 'active' : '' ?>">
          <i class="ti ti-user" aria-hidden="true"></i> Mijn profiel
        </a>
      <?php endif; ?>
      <a href="/contact.php" class="<?= $current === 'contact.php' ? 'active' : '' ?>">
        <i class="ti ti-mail" aria-hidden="true"></i> Contact
      </a>
    </nav>

    <div class="sidebar-bottom">
      <?php if (isset($_SESSION['user_id'])): ?>
        <span class="sidebar-user">
          <i class="ti ti-user-circle" aria-hidden="true"></i> <?= e($displayName) ?>
        </span>
        <a href="/logout.php">
          <i class="ti ti-logout" aria-hidden="true"></i> Uitloggen
        </a>
      <?php else: ?>
        <span class="sidebar-user">
          <i class="ti ti-user-circle" aria-hidden="true"></i> Bezoeker
        </span>
        <a href="/login.php">
          <i class="ti ti-login" aria-hidden="true"></i> Inloggen
        </a>
      <?php endif; ?>
    </div>
  </aside>

  <main class="content">