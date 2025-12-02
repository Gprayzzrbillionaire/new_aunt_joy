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
<!doctype html><html><head><meta charset="utf-8"><title>Register</title>
<link rel="stylesheet" href="assets/css/style.css"></head><body>
<?php render_nav(); ?>
<div class="container">
  <h1>Register</h1>
  <?php if (!empty($err)): ?><p style="color:red"><?= h($err) ?></p><?php endif; ?>
  <form method="post">
    <input type="hidden" name="token" value="<?= csrf_token() ?>">
    <label>Full Name <input name="name" type="text" required></label>
    <label>Email <input name="email" type="email" required></label>
    <label>Password <input name="password" type="password" required></label>
    <label>Confirm Password <input name="password_confirm" type="password" required></label>
    <button type="submit">Register</button>
  </form>
  <p>Already have an account? <a href="login.php">Login here</a></p>
</div>
</body></html>
