<?php
require_once 'includes/functions.php';
require 'db.php';
require_admin();

// Only delete when the form was posted (never through a plain link)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = (int)($_POST['id'] ?? 0);
  $stmt = $pdo->prepare("DELETE FROM games WHERE id = ?");
  $stmt->execute([$id]);
}

header('Location: /index.php');
exit;
