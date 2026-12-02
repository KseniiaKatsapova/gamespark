<?php
require 'db.php';
require 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM games WHERE id = ?");
$stmt->execute([$id]);
$game = $stmt->fetch(PDO::FETCH_ASSOC);

$statuses = game_statuses();
?>

<p class="back-row"><a href="/index.php" class="btn btn-reset">← Terug naar overzicht</a></p>

<?php if (!$game): ?>
  <p>Game niet gevonden.</p>
<?php else: ?>
  <div class="game-detail">

    <?php if ($game['image']): ?>
      <img src="/img/<?= e($game['image']) ?>" alt="">
    <?php endif; ?>

    <div>
      <h1><?= e($game['title']) ?> (<?= e($game['release_year']) ?>)</h1>

      <p>
        <span class="pill"><?= e($statuses[$game['status']]) ?></span>
        <span class="stars"><?= stars($game['rating'] === null ? null : (int)$game['rating']) ?></span>
      </p>
      <p>Platform: <?= e($game['platform']) ?> | Genre: <?= e($game['genre']) ?></p>
      <p><?= nl2br(e($game['story'] ?? 'Nog geen verhaal toegevoegd.')) ?></p>

      <?php if ($role === 'admin'): ?>
        <div class="actions">
          <a href="/edit.php?id=<?= (int)$game['id'] ?>" class="btn">Bewerken</a>
          <form method="post" action="/delete.php" onsubmit="return confirm('Weet je zeker dat je deze game wilt verwijderen?');">
            <input type="hidden" name="id" value="<?= (int)$game['id'] ?>">
            <button type="submit" class="btn btn-danger">Verwijderen</button>
          </form>
        </div>
      <?php endif; ?>
    </div>

  </div>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>