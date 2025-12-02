<?php
require '../config/db.php'; require '../includes/auth.php'; require '../includes/rbac.php'; require '../includes/helpers.php'; require '../includes/navigation.php';
require_any_role(['sales','admin']);
$pdo = db();
$orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Sales Orders</title>
<link rel="stylesheet" href="../assets/css/style.css"></head><body>
<?php render_nav(); ?>
<div class="container">
  <h1>Order Management</h1>
  <p style="color: var(--text-light);">Manage and update order statuses</p>
  <table>
    <thead><tr><th>Code</th><th>Customer</th><th>Total</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach($orders as $o): ?>
        <tr>
          <td><?= h($o['order_code']) ?></td>
          <td><?= h($o['delivery_address']) ?> (<?= h($o['contact_number']) ?>)</td>
          <td><?= mk($o['total']) ?></td>
          <td><?= h($o['status']) ?></td>
          <td>
            <form method="post" action="sales_update_status.php">
              <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
              <select name="status">
                <?php foreach(['Pending','Preparing','Out for Delivery','Delivered','Cancelled'] as $s): ?>
                  <option value="<?= $s ?>" <?= $o['status']===$s?'selected':'' ?>><?= $s ?></option>
                <?php endforeach; ?>
              </select>
              <button type="submit">Update</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body></html>