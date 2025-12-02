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
    if ($role === 'admin') $dest = 'admin_dashboard.php';
    elseif ($role === 'manager') $dest = 'manager_dashboard.php';
    elseif ($role === 'sales') $dest = 'sales_orders.php';
    header('Location: ' . $dest);
    exit;
  }
  $err = 'Invalid credentials';
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Login</title>
<link rel="stylesheet" href="assets/css/style.css"></head><body>
<?php render_nav(); ?>
<div class="container">
  <h1>Login</h1>
  <?php if (!empty($err)): ?><p style="color:red"><?= h($err) ?></p><?php endif; ?>
  <form method="post">
    <input type="hidden" name="token" value="<?= csrf_token() ?>">
    <label>Email <input name="email" type="email" required></label>
    <label>Password <input name="password" type="password" required></label>
    <button type="submit">Login</button>
  </form>
  <p>Don't have an account? <a href="register.php">Register here</a></p>
</div>
</body></html>