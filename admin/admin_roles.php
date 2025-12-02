<?php
require '../config/db.php'; require '../includes/auth.php'; require '../includes/rbac.php'; require '../includes/helpers.php'; require '../includes/navigation.php';
require_any_role(['admin']);
$roles = get_all_roles();
$pdo = db();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Roles & Permissions</title>
<link rel="stylesheet" href="../assets/css/style.css"></head><body>
<?php render_nav(); ?>
<div class="container">
  <h1>Roles & Permissions</h1>
  <p>The system has the following roles configured:</p>

  <table>
    <thead><tr><th>Role</th><th>Users Count</th><th>Description</th></tr></thead>
    <tbody>
      <?php foreach($roles as $r): 
        $count = $pdo->query("SELECT COUNT(*) as cnt FROM users WHERE role_id=".(int)$r['id'])->fetch()['cnt'];
      ?>
        <tr>
          <td><strong><?= h($r['name']) ?></strong></td>
          <td><?= (int)$count ?> users</td>
          <td>
            <?php if ($r['name'] === 'customer'): ?>
              Regular customers who can browse menu and place orders
            <?php elseif ($r['name'] === 'sales'): ?>
              Sales staff who can update order statuses
            <?php elseif ($r['name'] === 'manager'): ?>
              Managers who can view sales reports and analytics
            <?php elseif ($r['name'] === 'admin'): ?>
              Administrators with full system access
            <?php else: ?>
              <?= h($r['name']) ?>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="card" style="margin-top: 2rem;">
    <h2>Role Information</h2>
    <ul style="line-height: 1.8;">
      <li><strong>Customer:</strong> Can browse menu, add items to cart, place orders, view order history</li>
      <li><strong>Sales:</strong> Can update order statuses and manage delivery information</li>
      <li><strong>Manager:</strong> Can view sales reports, export data, analyze top sellers</li>
      <li><strong>Admin:</strong> Full access - manage users, roles, meals, settings, and all system functions</li>
    </ul>
  </div>

  <div class="card" style="margin-top: 1rem;">
    <h2>Promote User to Admin</h2>
    <p>To promote a user to admin role, go to <a href="admin_users.php">User Management</a> and edit the user, then change their role to "admin".</p>
  </div>
</div>
<footer>&copy; <?= date('Y') ?> Aunt Joy Restaurant, Mzuzu</footer>
</body></html>
