<?php
// Shared form for create.php and edit.php
// Expects: $game (array), $errors (array), $formTitle, $submitLabel, $cancelUrl
$chosenPlatforms = $game['platform'] === '' ? [] : explode(', ', $game['platform']);
?>
<h1><?= e($formTitle) ?></h1>

<?php foreach ($errors as $error): ?>
  <p class="error"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="form">
  <label>Titel
    <input type="text" name="title" value="<?= e($game['title']) ?>" required>
  </label>

  <label>Jaar
    <input type="number" name="release_year" min="1970" max="2100" value="<?= e($game['release_year']) ?>" required>
  </label>

  <fieldset>
    <legend>Platform</legend>
    <?php foreach (game_platforms() as $p): ?>
      <label class="check">
        <input type="checkbox" name="platform[]" value="<?= e($p) ?>" <?= in_array($p, $chosenPlatforms) ? 'checked' : '' ?>>
        <?= e($p) ?>
      </label>
    <?php endforeach; ?>
  </fieldset>

  <label>Genre
    <select name="genre" required>
      <option value="">Kies een genre</option>
      <?php foreach (game_genres() as $g): ?>
        <option value="<?= e($g) ?>" <?= $game['genre'] === $g ? 'selected' : '' ?>><?= e($g) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  <label>Status
    <select name="status" required>
      <option value="">Kies een status</option>
      <?php foreach (game_statuses() as $value => $label): ?>
        <option value="<?= e($value) ?>" <?= $game['status'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select>
    <label>Rating</label>
<div class="star-rating" id="starRating" data-current="<?= (int)($game['rating'] ?? 0) ?>">
  <button type="button" class="star" data-value="1" aria-label="1 ster">★</button>
  <button type="button" class="star" data-value="2" aria-label="2 sterren">★</button>
  <button type="button" class="star" data-value="3" aria-label="3 sterren">★</button>
  <button type="button" class="star" data-value="4" aria-label="4 sterren">★</button>
  <button type="button" class="star" data-value="5" aria-label="5 sterren">★</button>
</div>
<input type="hidden" name="rating" id="ratingInput" value="<?= e($game['rating'] ?? '') ?>">
  </label>
  <label>Verhaal
    <textarea name="story" rows="6"><?= e($game['story']) ?></textarea>
  </label>

  <label>Afbeelding (jpg, png of webp, max. 2 MB)
    <?php if ($game['image']): ?>
      <span class="current-image"><img src="/img/<?= e($game['image']) ?>" alt=""> Huidige afbeelding blijft staan als je niets kiest.</span>
    <?php endif; ?>
    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
  </label>

  <div class="actions">
    <button type="submit" class="btn"><?= e($submitLabel) ?></button>
    <a href="<?= e($cancelUrl) ?>" class="btn">Annuleren</a>
  </div>
</form>
