<?php
require_once 'includes/functions.php';
require 'db.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM games WHERE id = ?");
$stmt->execute([$id]);
$game = $stmt->fetch(PDO::FETCH_ASSOC);

$errors = [];

if ($game && $_SERVER['REQUEST_METHOD'] === 'POST') {
  [$game, $errors] = read_game_input($game['image']);

  if (!$errors) {
    $stmt = $pdo->prepare("UPDATE games SET title = ?, release_year = ?, platform = ?, genre = ?,
                           status = ?, rating = ?, story = ?, image = ? WHERE id = ?");
    $stmt->execute([$game['title'], $game['release_year'], $game['platform'], $game['genre'],
                    $game['status'], $game['rating'], $game['story'], $game['image'], $id]);
    header('Location: /details.php?id=' . $id);
    exit;
  }
}

require 'includes/header.php';

if (!$game): ?>
  <p>Game niet gevonden.</p>
  <p><a href="/index.php" class="btn">← Terug</a></p>
<?php else:
  $formTitle   = 'Game bewerken';
  $submitLabel = 'Opslaan';
  $cancelUrl   = '/details.php?id=' . $id;
  require 'includes/game_form.php';
endif;

require 'includes/footer.php';
