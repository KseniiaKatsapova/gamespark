<?php
require 'db.php';
session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);

  try {
    $stmt = $pdo->prepare("INSERT INTO users (username, name, password) VALUES (?, ?, ?)");
    $stmt->execute([$username, $username, $hash]);
    header('Location: /login.php');
    exit;
  } catch (PDOException $ex) {
    $error = 'Deze gebruikersnaam bestaat al.';
  }
}

require 'includes/header.php';
?>
<div class="center-box">
  <h1>Registreren</h1>

  <form method="post" class="form">
    <label>Gebruikersnaam *
      <input type="text" name="username" required>
    </label>

    <label>Wachtwoord *
      <input type="password" name="password" required>
    </label>

    <?php if ($error): ?>
      <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="actions">
      <button class="btn">Registreren</button>
      <a href="/login.php" class="btn btn-reset">← Terug naar inloggen</a>
    </div>
  </form>
</div>

<?php require 'includes/footer.php'; ?>