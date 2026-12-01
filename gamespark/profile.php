<?php
require_once 'includes/functions.php';
require 'db.php';
require_login();

$message = '';
$error = '';

// change name
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');

  if ($name === '' || mb_strlen($name) > 50) {
    $error = 'Vul een naam in (max. 50 tekens).';
  } else {
    $stmt = $pdo->prepare("UPDATE users SET name = ? WHERE id = ?");
    $stmt->execute([$name, $_SESSION['user_id']]);
    $_SESSION['name'] = $name;   // so the top right changes straight away
    $message = 'Naam opgeslagen.';
  }
}

$stmt = $pdo->prepare("SELECT username, name, role FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

require 'includes/header.php';
?>
<h1>Mijn profiel</h1>

<div class="profile-card">
  <p><strong>Gebruikersnaam:</strong> <?= e($user['username']) ?></p>
  <p><strong>Rol:</strong> <?= e(ucfirst($user['role'])) ?></p>
</div>

<?php if ($message): ?><p class="success"><?= e($message) ?></p><?php endif; ?>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

<form method="post" class="form">
  <label>Naam
    <input type="text" name="name" value="<?= e($user['name']) ?>" required>
  </label>
  <div class="actions">
    <button type="submit" class="btn">Opslaan</button>
  </div>
</form>

<?php require 'includes/footer.php'; ?>
