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
  <title>GameSpark</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="page">

  <header class="site-header">
    <img src="/img/logo.png" alt="GameSparkLogo">
    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="/profile.php"><?= e($displayName) ?></a>
    <?php else: ?>
      <span>Bezoeker</span>
    <?php endif; ?>
  </header>

  <aside class="sidebar">
    <nav class="sidebar-links">
      <a href="/index.php" class="<?= in_array($current, $gamePages) ? 'active' : '' ?>">Overzicht</a>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="/profile.php" class="<?= $current === 'profile.php' ? 'active' : '' ?>">Mijn profiel</a>
      <?php endif; ?>
      <a href="/contact.php" class="<?= $current === 'contact.php' ? 'active' : '' ?>">Contact</a>
    </nav>
    <div class="sidebar-bottom">
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="/logout.php">Uitloggen</a>
      <?php else: ?>
        <a href="/login.php">Inloggen</a>
      <?php endif; ?>
    </div>
  </aside>

  <main class="content">
