<?php
require 'config/db.php'; require 'includes/auth.php'; require 'includes/csrf.php'; require 'includes/helpers.php'; require 'includes/navigation.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check($_POST['token'] ?? '');
  $name = $_POST['name'] ?? '';
  $email = $_POST['email'] ?? '';
  $pass  = $_POST['password'] ?? '';
  $pass_confirm = $_POST['password_confirm'] ?? '';
  $err = register($name, $email, $pass, $pass_confirm);
  if (!$err) { header('Location: login.php'); exit; }
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Create Account | Sign Up</title>
<link rel="stylesheet" href="assets/css/modern.css"></head><body>
<div class="auth-container">
  <h1>Create Account</h1>
  <p>Join Aunt Joy Restaurant today</p>
  <?php if (!empty($err)): ?><div class="alert alert-error"><?= h($err) ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="token" value="<?= csrf_token() ?>">
    <input name="name" type="text" placeholder="Full Name" required>
    <input name="email" type="email" placeholder="Email Address" required>
    <input name="password" type="password" placeholder="Password" required>
    <input name="password_confirm" type="password" placeholder="Confirm Password" required>
    <button type="submit">Create Account</button>
  </form>
  <div class="footer-link">
    Already have an account? <a href="login.php">Sign in</a>
  </div>
</div>
</body></html>
