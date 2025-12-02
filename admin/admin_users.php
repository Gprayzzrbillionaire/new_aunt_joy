<?php
require '../config/db.php'; require '../includes/auth.php'; require '../includes/rbac.php'; require '../includes/helpers.php'; require '../includes/navigation.php';
require_any_role(['admin']);
$pdo = db();
$msg = '';
$current_user = user();
$role_label = strtolower($current_user['role'] ?? '') === 'admin' ? 'Admin' : 'Customer';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $action = $_POST['action'] ?? '';
  
  if ($action === 'update') {
    $id = (int)($_POST['id'] ?? 0);
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $role_id = (int)($_POST['role_id'] ?? 1);
    $is_active = (int)($_POST['is_active'] ?? 1);
    if (update_user($id, $name, $email, $role_id, $is_active)) {
      $msg = 'User updated successfully';
    } else {
      $msg = 'Error updating user';
    }
  } elseif ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id === $current_user['id']) {
      $msg = 'Cannot delete your own account';
    } elseif (delete_user($id)) {
      $msg = 'User deleted successfully';
    } else {
      $msg = 'Error deleting user';
    }
  }
}

$users = get_all_users();
$roles = get_all_roles();
$edit_user = null;
if (isset($_GET['edit'])) {
  $edit_user = get_user_by_id((int)$_GET['edit']);
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>User Management</title>
<link rel="stylesheet" href="../assets/css/style.css"></head><body>
<?php render_nav(); ?>
<div class="container">
  <h1>User Management</h1>
  <?php if ($msg): ?><p style="<?= str_contains($msg, 'Error') ? 'color:red' : 'color:green' ?>"><?= h($msg) ?></p><?php endif; ?>

  <?php if ($edit_user): ?>
  <div class="card" style="margin-bottom: 2rem;">
    <h2>Edit User</h2>
    <form method="post">
      <input type="hidden" name="action" value="update">
      <input type="hidden" name="id" value="<?= (int)$edit_user['id'] ?>">
      <label>Name <input name="name" value="<?= h($edit_user['name']) ?>" required></label>
      <label>Email <input name="email" type="email" value="<?= h($edit_user['email']) ?>" required></label>
      <label>Role
        <select name="role_id" required>
          <?php foreach($roles as $r): ?>
            <option value="<?= (int)$r['id'] ?>" <?= $r['id']==$edit_user['role_id']?'selected':'' ?>><?= h($r['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>Active
        <select name="is_active">
          <option value="1" <?= $edit_user['is_active']==1?'selected':'' ?>>Yes</option>
          <option value="0" <?= $edit_user['is_active']==0?'selected':'' ?>>No</option>
        </select>
      </label>
      <button type="submit">Update User</button>
      <a class="btn" href="admin_users.php">Cancel</a>
    </form>
  </div>
  <?php endif; ?>

  <h2>All Users (<?= count($users) ?>)</h2>
  <table>
    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach($users as $u): ?>
        <tr>
          <td><?= h($u['name']) ?></td>
          <td><?= h($u['email']) ?></td>
          <td><?= h($u['role_name']) ?></td>
          <td><?= $u['is_active'] ? 'Active' : 'Inactive' ?></td>
          <td>
            <a class="btn" href="admin_users.php?edit=<?= (int)$u['id'] ?>">Edit</a>
            <?php if ($u['id'] !== $current_user['id']): ?>
            <form method="post" style="display:inline" onsubmit="return confirm('Delete this user?')">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
              <button type="submit" style="background: var(--danger)">Delete</button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<footer>&copy; <?= date('Y') ?> Aunt Joy Restaurant, Mzuzu</footer>
</body></html>
