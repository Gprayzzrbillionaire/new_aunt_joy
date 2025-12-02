<?php
require '../config/db.php'; require '../includes/auth.php'; require '../includes/rbac.php'; require '../includes/helpers.php'; require '../includes/csrf.php';
require '../includes/navigation.php';

require_role('admin');
$pdo = db();
$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  csrf_check($_POST['token'] ?? '');
  $userId = (int)($_POST['user_id'] ?? 0);
  $adminRoleId = get_role_id('admin');
  if ($userId <= 0 || !$adminRoleId) {
    $msg = 'Invalid request';
  } else {
    $stmt = $pdo->prepare("SELECT r.name FROM users u JOIN roles r ON r.id=u.role_id WHERE u.id=?");
    $stmt->execute([$userId]);
    $roleName = $stmt->fetchColumn();
    if (!$roleName) {
      $msg = 'User not found';
    } elseif ($roleName === 'admin') {
      $msg = 'User is already an admin';
    } else {
      $upd = $pdo->prepare("UPDATE users SET role_id=? WHERE id=?");
      $upd->execute([$adminRoleId, $userId]);
      $msg = 'User promoted to admin';
    }
  }
}
$eligibleUsers = $pdo->query("SELECT u.id, u.name, u.email, r.name AS role_name FROM users u JOIN roles r ON r.id=u.role_id WHERE r.name <> 'admin' ORDER BY u.created_at DESC")->fetchAll();
$stats = get_system_stats();
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin Dashboard</title>
<link rel="stylesheet" href="../assets/css/modern.css"></head><body>
<?php render_nav(); ?>
<div class="container">
  <h1>Admin Dashboard</h1>
  <?php if ($msg): ?>
    <div class="alert <?= $msg==='User promoted to admin' ? 'alert-success' : 'alert-error' ?>"><?= h($msg) ?></div>
  <?php endif; ?>
  <section>
    <h2>System Statistics</h2>
    <div class="grid">
      <div class="card">
        <h3>Total Users</h3>
        <p style="font-size: 2rem; color: var(--accent); margin: 0;"><?= (int)$stats['users'] ?></p>
        <a class="btn" href="admin_users.php">Manage Users</a>
      </div>
      <div class="card">
        <h3>Total Meals</h3>
        <p style="font-size: 2rem; color: var(--accent); margin: 0;"><?= (int)$stats['meals'] ?></p>
        <a class="btn" href="admin_meals.php">Manage Meals</a>
      </div>
      <div class="card">
        <h3>Total Orders</h3>
        <p style="font-size: 2rem; color: var(--accent); margin: 0;"><?= (int)$stats['orders'] ?></p>
        <a class="btn" href="sales_orders.php">View Orders</a>
      </div>
      <div class="card">
        <h3>Total Revenue</h3>
        <p style="font-size: 2rem; color: var(--accent); margin: 0;"><?= mk($stats['revenue']) ?></p>
        <a class="btn" href="manager_dashboard.php">Reports</a>
      </div>
    </div>
  </section>

  <section>
    <h2>Admin Functions</h2>
    <div class="grid">
      <div class="card">
        <h3>User Management</h3>
        <p>View, edit, delete users and assign roles</p>
        <a class="btn" href="admin_users.php">Manage Users</a>
      </div>
      <div class="card">
        <h3>Roles & Permissions</h3>
        <p>Manage system roles and permissions</p>
        <a class="btn" href="admin_roles.php">Manage Roles</a>
      </div>
      <div class="card">
        <h3>Meal Management</h3>
        <p>Add, edit, and delete menu items</p>
        <a class="btn" href="admin_meals.php">Manage Meals</a>
      </div>
      <div class="card">
        <h3>System Settings</h3>
        <p>Configure system-wide settings</p>
        <a class="btn" href="admin_settings.php">Settings</a>
      </div>
    </div>
  </section>

  <section>
      <h2>User Promotion</h2>
      <?php if ($eligibleUsers): ?>
        <form method="post" class="card" style="max-width: 520px;">
          <input type="hidden" name="token" value="<?= csrf_token() ?>">
          <label>Select User
            <select name="user_id" required>
              <?php foreach ($eligibleUsers as $u): ?>
                <option value="<?= (int)$u['id'] ?>"><?= h($u['name']) ?> (<?= h($u['email']) ?>) - <?= h(ucfirst($u['role_name'])) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <button type="submit">Promote</button>
        </form>
      <?php else: ?>
        <p class="card" style="max-width:520px;">All users are already admins.</p>
      <?php endif; ?>
    </div>
  </section>
<footer>&copy; <?= date('Y') ?> Aunt Joy Restaurant, Mzuzu</footer>
</body></html>
