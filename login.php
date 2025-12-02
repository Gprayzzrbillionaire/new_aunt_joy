<?php
require 'config/db.php'; require 'includes/auth.php'; require 'includes/csrf.php'; require 'includes/helpers.php'; require 'includes/navigation.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check($_POST['token'] ?? '');
  $email = $_POST['email'] ?? '';
  $pass  = $_POST['password'] ?? '';
  if (login($email, $pass)) {
    $u = user();
    $role = strtolower($u['role'] ?? '');
    $dest = 'index.php';
    if ($role === 'admin') $dest = 'admin/admin_dashboard.php';
    elseif ($role === 'manager') $dest = 'manager/manager_dashboard.php';
    elseif ($role === 'sales') $dest = 'sales/sales_orders.php';
    header('Location: ' . $dest);
    exit;
  }
  $err = 'Invalid credentials';
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Welcome Back | Sign In</title>
<link rel="stylesheet" href="assets/css/modern.css"></head><body>
<div class="auth-container">
  <h1>Welcome back</h1>
  <p>Sign in to access your Aunt Joy account</p>
  <?php if (!empty($err)): ?><div class="alert alert-error"><?= h($err) ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="token" value="<?= csrf_token() ?>">
    <input name="email" type="email" placeholder="Enter your email" required>
    <input name="password" type="password" placeholder="Enter your password" required>
    <button type="submit">Sign In</button>
  </form>
  <div class="footer-link">
    Don't have an account? <a href="register.php">Sign up</a>
  </div>
</div>
</body></html>