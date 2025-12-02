<?php
session_start();
require 'db.php'; require 'csrf.php'; require 'helpers.php';
$pdo = db();

$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM users WHERE role_id = 2");
$admin_exists = $stmt->fetch()['cnt'] > 0;
$msg = '';

if ($admin_exists) {
  exit('<div style="max-width:600px;margin:2rem auto;padding:2rem;text-align:center;font-family:system-ui"><h1>✓ Setup Complete</h1><p>An admin account already exists.</p><p><a href="index.php">Go to home</a> | <a href="login.php">Login</a></p></div>');
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check($_POST['token'] ?? '');
  $name = $_POST['name'] ?? '';
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';
  $password_confirm = $_POST['password_confirm'] ?? '';

  if (!$name || !$email || !$password) {
    $msg = 'All fields required';
  } elseif (strlen($password) < 6) {
    $msg = 'Password must be at least 6 characters';
  } elseif ($password !== $password_confirm) {
    $msg = 'Passwords do not match';
  } else {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
      $msg = 'Email already registered';
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role_id, is_active) VALUES (?, ?, ?, 2, 1)");
      if ($stmt->execute([$name, $email, $hash])) {
        exit('<div style="max-width:600px;margin:2rem auto;padding:2rem;text-align:center;font-family:system-ui;background:#f0f9f7;border-radius:8px"><h1 style="color:#27ae60">✓ Admin Account Created!</h1><p style="font-size:1.1rem">Your admin account has been set up successfully.</p><p><a href="login.php" style="display:inline-block;margin-top:1rem;padding:0.75rem 1.5rem;background:#27ae60;color:white;text-decoration:none;border-radius:6px">Login Now</a></p></div>');
      } else {
        $msg = 'Error creating account';
      }
    }
  }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Initial Setup</title>
<link rel="stylesheet" href="assets/css/style.css"></head><body>
<header><nav><a href="index.php">Home</a></nav></header>
<div class="container">
  <div style="max-width:600px;margin:0 auto">
    <h1>Welcome to Aunt Joy Restaurant</h1>
    <p style="font-size:1.1rem;color:#7f8c8d;text-align:center">Let's create your admin account to get started</p>
    
    <?php if ($msg): ?>
      <p style="color:var(--danger);background:rgba(231,76,60,0.1);padding:0.75rem;border-radius:8px;border-left:4px solid var(--danger)"><?= h($msg) ?></p>
    <?php endif; ?>

    <form method="post" class="card">
      <h2 style="margin-top:0">Create Admin Account</h2>
      <input type="hidden" name="token" value="<?= csrf_token() ?>">
      
      <label>
        Full Name
        <input type="text" name="name" placeholder="Your name" required autofocus>
      </label>
      
      <label>
        Email Address
        <input type="email" name="email" placeholder="admin@example.com" required>
      </label>
      
      <label>
        Password
        <input type="password" name="password" placeholder="At least 6 characters" required>
      </label>
      
      <label>
        Confirm Password
        <input type="password" name="password_confirm" placeholder="Confirm password" required>
      </label>
      
      <button type="submit" style="width:100%">Create Admin Account</button>
    </form>
  </div>
</div>
<footer>&copy; <?= date('Y') ?> Aunt Joy Restaurant, Mzuzu</footer>
</body></html>
