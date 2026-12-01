<?php
require_once 'includes/functions.php';

$sent = false;
$error = '';
$name = $email = $message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name    = trim($_POST['name'] ?? '');
  $email   = trim($_POST['email'] ?? '');
  $message = trim($_POST['message'] ?? '');

  if ($name === '' || $message === '') {
    $error = 'Vul je naam en bericht in.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Vul een geldig e-mailadres in.';
  } else {
    // TODO: send an e-mail or save it in the database
    $sent = true;
  }
}

require 'includes/header.php';
?>
<h1>Contact</h1>

<?php if ($sent): ?>
  <p class="success">Bedankt <?= e($name) ?>, we hebben je bericht ontvangen.</p>
<?php else: ?>
  <p>Vragen of opmerkingen over GameSpark? Stuur ons een bericht.</p>

  <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

  <form method="post" class="form">
    <label>Naam
      <input type="text" name="name" value="<?= e($name) ?>" required>
    </label>
    <label>E-mail
      <input type="email" name="email" value="<?= e($email) ?>" required>
    </label>
    <label>Bericht
      <textarea name="message" rows="6" required><?= e($message) ?></textarea>
    </label>
    <div class="actions">
      <button type="submit" class="btn">Versturen</button>
    </div>
  </form>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
