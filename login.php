<?php
require 'db.php';
session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
  $stmt->execute([trim($_POST['username'])]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user && password_verify($_POST['password'], $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id']  = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['name']     = $user['name'];
    $_SESSION['role']     = $user['role'];
    header('Location: /index.php');
    exit;
  }
  $error = 'Onjuiste gebruikersnaam of wachtwoord.';
}

require 'includes/header.php';
?>
<div class="center-box">
  <h1>Inloggen</h1>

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
      <button class="btn">Inloggen</button>
      <a href="/index.php" class="btn btn-reset">← Terug naar overzicht</a>
    </div>
  </form>

  <p><a href="/register.php">Nog geen account? Registreren</a></p>
</div>
<?php require 'includes/footer.php'; ?>