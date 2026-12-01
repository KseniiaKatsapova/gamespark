<?php
require_once 'includes/functions.php';
require 'db.php';
require_admin();

$errors = [];
$game = ['title' => '', 'release_year' => '', 'platform' => '', 'genre' => '',
         'status' => '', 'rating' => null, 'story' => null, 'image' => null];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  [$game, $errors] = read_game_input();

  if (!$errors) {
    $stmt = $pdo->prepare("INSERT INTO games (title, release_year, platform, genre, status, rating, story, image)
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$game['title'], $game['release_year'], $game['platform'], $game['genre'],
                    $game['status'], $game['rating'], $game['story'], $game['image']]);
    header('Location: /details.php?id=' . $pdo->lastInsertId());
    exit;
  }
}

require 'includes/header.php';

$formTitle   = 'Nieuwe game';
$submitLabel = 'Opslaan';
$cancelUrl   = '/index.php';
require 'includes/game_form.php';

require 'includes/footer.php';
