<?php
// Make sure the session is always started
if (session_status() === PHP_SESSION_NONE) session_start();

// Safely print text (prevents XSS)
function e($text) {
  return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// Turn 4 into ★★★★☆, and NULL into a dash
function stars($rating) {
  if ($rating === null) return '–';
  return str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
}

// ---------- access control ----------

// Only for logged in users
function require_login() {
  if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
  }
}

// Only for admins
function require_admin() {
  require_login();
  if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit('Geen toegang.');
  }
}

// ---------- game options (used by create.php and edit.php) ----------

function game_platforms() {
  return ['PC', 'PlayStation', 'Xbox', 'Switch'];
}

function game_genres() {
  return ['Action', 'Adventure', 'RPG'];
}

function game_statuses() {
  return ['uitgespeeld' => 'Uitgespeeld', 'speelt nu' => 'Speelt nu', 'wishlist' => 'Wishlist'];
}
// Is there already a game with this title?
// $ignore_id is the game we are editing, so a game doesn't count as a duplicate of itself.
function game_exists($pdo, $title, $ignore_id = 0) {
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM games WHERE LOWER(title) = LOWER(?) AND id != ?");
  $stmt->execute([$title, $ignore_id]);
  return $stmt->fetchColumn() > 0;
}

// Read + check the game form. Returns [$game, $errors].
// $game has the same keys as the columns in the games table.
function read_game_input($pdo, $current_image = null, $ignore_id = 0) {
  $errors = [];

  $title    = trim($_POST['title'] ?? '');
  $year     = trim($_POST['release_year'] ?? '');
  $genre    = $_POST['genre'] ?? '';
  $status   = $_POST['status'] ?? '';
  $rating   = $_POST['rating'] ?? '';
  $story    = trim($_POST['story'] ?? '');
  // only keep platforms that are in our list
  $platforms = array_values(array_intersect(game_platforms(), (array)($_POST['platform'] ?? [])));

  if ($title === '' || mb_strlen($title) > 100) $errors[] = 'Vul een titel in (max. 100 tekens).';
    if ($title !== '' && game_exists($pdo, $title, $ignore_id)) $errors[] = 'Deze game bestaat al.';
  if (!ctype_digit($year) || $year < 1970 || $year > 2100) $errors[] = 'Vul een geldig jaar in.';
  if (empty($platforms)) $errors[] = 'Kies minstens één platform.';
  if (!in_array($genre, game_genres(), true)) $errors[] = 'Kies een genre.';
  if (!array_key_exists($status, game_statuses())) $errors[] = 'Kies een status.';
  if ($rating !== '' && !in_array($rating, ['1', '2', '3', '4', '5'], true)) {
    $errors[] = 'Rating moet 1 t/m 5 zijn.';
}

  // optional image upload
  $image = $current_image;
  $upload = null;
  if (!empty($_FILES['image']['name'])) {
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
      $errors[] = 'Uploaden van de afbeelding is mislukt.';
    } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
      $errors[] = 'De afbeelding is te groot (max. 2 MB).';
    } elseif (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || !getimagesize($_FILES['image']['tmp_name'])) {
      $errors[] = 'Alleen jpg, png of webp afbeeldingen.';
    } else {
      $upload = uniqid('game_') . '.' . $ext;
    }
  }

  // everything fine? then really save the file
  if (!$errors && $upload) {
    move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../img/' . $upload);
    $image = $upload;
  }

  $game = [
    'title'        => $title,
    'release_year' => $year,
    'platform'     => implode(', ', $platforms),
    'genre'        => $genre,
    'status'       => $status,
    'rating'       => $rating === '' ? null : (int)$rating,
    'story'        => $story === '' ? null : $story,
    'image'        => $image,
  ];
  return [$game, $errors];
}
