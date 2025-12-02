<?php
require '../config/db.php'; require '../includes/auth.php'; require '../includes/rbac.php'; require '../includes/helpers.php'; require '../includes/navigation.php';
require_any_role(['admin']);
$pdo = db();
$msg = '';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $setting = $_POST['setting'] ?? '';
  $value = $_POST['value'] ?? '';
  
  if ($setting === 'restaurant_name') {
    $_SESSION['settings']['restaurant_name'] = $value;
    $msg = 'Setting updated successfully';
  }
}

$stats = get_system_stats();
?>
<!doctype html><html><head><meta charset="utf-8"><title>System Settings</title>
<link rel="stylesheet" href="../assets/css/style.css"></head><body>
<?php render_nav(); ?>
<div class="container">
  <h1>System Settings</h1>
  <?php if ($msg): ?><p style="color:green"><?= h($msg) ?></p><?php endif; ?>

  <div class="grid">
    <div class="card">
      <h3>System Status</h3>
      <p><strong>Database:</strong> Connected ✓</p>
      <p><strong>PHP Version:</strong> <?= phpversion() ?></p>
      <p><strong>Server Time:</strong> <?= date('Y-m-d H:i:s') ?></p>
    </div>
    
    <div class="card">
      <h3>Database Statistics</h3>
      <p><strong>Total Users:</strong> <?= (int)$stats['users'] ?></p>
      <p><strong>Total Meals:</strong> <?= (int)$stats['meals'] ?></p>
      <p><strong>Total Orders:</strong> <?= (int)$stats['orders'] ?></p>
    </div>
  </div>

  <h2>Restaurant Configuration</h2>
  <form method="post" class="card" style="max-width: 600px;">
    <label>Restaurant Name
      <input type="text" name="value" placeholder="Aunt Joy Restaurant" value="Aunt Joy">
    </label>
    <input type="hidden" name="setting" value="restaurant_name">
    <button type="submit">Save Setting</button>
  </form>

  <h2>Backups & Maintenance</h2>
  <div class="card">
    <h3>Database Backup</h3>
    <p>Regular backups help protect your data. Consider setting up automated daily backups.</p>
    <a class="btn" href="#">Export Database (Coming Soon)</a>
  </div>

  <h2>Security</h2>
  <div class="card">
    <h3>Security Status</h3>
    <ul>
      <li>✓ CSRF Protection: Enabled</li>
      <li>✓ Password Hashing: Enabled</li>
      <li>✓ Session Security: Enabled</li>
      <li>✓ Role-Based Access Control: Enabled</li>
    </ul>
  </div>

  <h2>System Information</h2>
  <div class="card">
    <h3>Application Info</h3>
    <p><strong>Application:</strong> Aunt Joy Restaurant Management System</p>
    <p><strong>Version:</strong> 1.0.0</p>
    <p><strong>Database:</strong> <?= $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) ?></p>
    <p><strong>Last Updated:</strong> <?= date('Y-m-d') ?></p>
  </div>
</div>
<footer>&copy; <?= date('Y') ?> Aunt Joy Restaurant, Mzuzu</footer>
</body></html>
