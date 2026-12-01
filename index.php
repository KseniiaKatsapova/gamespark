<?php
require 'db.php';
require 'includes/header.php';

$zoeken   = trim($_GET['zoeken'] ?? '');
$platform = $_GET['platform'] ?? '';
$genre    = $_GET['genre']    ?? '';
$status   = $_GET['status']   ?? '';
$rating   = $_GET['rating']   ?? '';
$sort     = $_GET['sort']     ?? 'titel';

$sorts = [
  'titel'  => 'title ASC',                       // A to Z
  'nieuw'  => 'release_year DESC, title ASC',    // newest year first
  'rating' => 'rating DESC, title ASC',          // highest rating first
];
$sortLabels = ['titel' => 'A–Z', 'nieuw' => 'Nieuwste eerst', 'rating' => 'Hoogste rating'];

// If someone types something strange in the address bar, fall back to A-Z
if (!array_key_exists($sort, $sorts)) $sort = 'titel';

$sql = "SELECT * FROM games WHERE 1=1";
$params = [];   // the values that replace the ? marks, in the same order

if ($zoeken !== '') {
  $sql .= " AND (title LIKE ? OR story LIKE ?)";
  $params[] = "%$zoeken%";   // % means "anything before/after", so "zel" finds "Zelda"
  $params[] = "%$zoeken%";   // a second ? needs a second value
}
if ($platform !== '') { $sql .= " AND platform LIKE ?"; $params[] = "%$platform%"; }
if ($genre !== '')    { $sql .= " AND genre = ?";       $params[] = $genre; }
if ($status !== '')   { $sql .= " AND status = ?";      $params[] = $status; }
if ($rating !== '')   { $sql .= " AND rating >= ?";     $params[] = (int)$rating; }

// ORDER BY can't use a ? mark, so we only paste in text from OUR OWN list above.
// That's safe, because the visitor can only choose a key, never write SQL.
$sql .= " ORDER BY " . $sorts[$sort];

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$games = $stmt->fetchAll(PDO::FETCH_ASSOC);

// The lists for the dropdowns come from functions.php, so create.php,
// edit.php and this page always use the same options.
$platforms = game_platforms();
$genres    = game_genres();
$statuses  = game_statuses();
?>

<h1>Overzicht</h1>

<form method="get">
  <div class="top-row">
    <?php if ($role === 'admin'): ?>
      <a href="/create.php" class="btn"><i class="ti ti-plus" aria-hidden="true"></i> Nieuwe game</a>
    <?php endif; ?>

      <label class="zoek">
      <i class="ti ti-search" aria-hidden="true"></i>
      <input type="text" name="zoeken" id="live-search" autocomplete="off" placeholder="Zoek op titel of verhaal" value="<?= e($zoeken) ?>">
    </label>
  </div>

  <hr class="scheiding">

  <div class="filters">
    <select name="platform">
      <option value="">Platform</option>
      <?php foreach ($platforms as $p): ?>
        <option value="<?= e($p) ?>" <?= $platform === $p ? 'selected' : '' ?>><?= e($p) ?></option>
      <?php endforeach; ?>
    </select>

    <select name="genre">
      <option value="">Genre</option>
      <?php foreach ($genres as $g): ?>
        <option value="<?= e($g) ?>" <?= $genre === $g ? 'selected' : '' ?>><?= e($g) ?></option>
      <?php endforeach; ?>
    </select>

    <select name="status">
      <option value="">Status</option>
      <?php foreach ($statuses as $value => $label): ?>
        <option value="<?= e($value) ?>" <?= $status === $value ? 'selected' : '' ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select>

    <select name="rating">
      <option value="">Rating</option>
      <?php for ($i = 1; $i <= 5; $i++): ?>
        <option value="<?= $i ?>" <?= $rating == $i ? 'selected' : '' ?>><?= $i ?>+ sterren</option>
      <?php endfor; ?>
    </select>

    <button type="submit" class="btn">Filter</button>
    <a href="/index.php" class="btn btn-reset">Reset</a>
  </div>

  <div class="result-bar">
    <p class="result-count">
      <?= count($games) ?> <?= count($games) === 1 ? 'game' : 'games' ?> gevonden
    </p>

    <label class="sorteer">
      Sorteren:
      <select name="sort" onchange="this.form.submit()">
        <?php foreach ($sortLabels as $key => $label): ?>
          <option value="<?= e($key) ?>" <?= $sort === $key ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </div>
</form>

<div class="game-list">
  <?php foreach ($games as $game): ?>
    <div class="game-row">
      <div class="thumb">
        <?php if ($game['image']): ?>
          <img src="/img/<?= e($game['image']) ?>" alt="">
        <?php else: ?>
          img
        <?php endif; ?>
      </div>

      <div class="game-info">
        <strong><?= e($game['title']) ?> (<?= e($game['release_year']) ?>)</strong>
        <small><?= e($game['platform']) ?></small>
      </div>

      <span class="pill"><?= e($statuses[$game['status']] ?? $game['status']) ?></span>
      <span class="stars"><?= stars($game['rating'] === null ? null : (int)$game['rating']) ?></span>
      <a href="/details.php?id=<?= (int)$game['id'] ?>" class="btn">Details</a>
    </div>
  <?php endforeach; ?>

  <?php if (empty($games)): ?>
    <p>Geen games gevonden.</p>
  <?php endif; ?>
</div>

<?php if ($role === 'bezoeker'): ?>
  <p class="note">Bezoeker: alleen bekijken. Geen knoppen voor toevoegen, bewerken of verwijderen.</p>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>