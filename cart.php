<?php
require 'config/db.php'; require 'includes/auth.php'; require 'includes/rbac.php'; require 'includes/helpers.php'; require 'includes/navigation.php';
require_not_any_role(['admin', 'manager', 'sales']);
$pdo = db();
$cart = $_SESSION['cart'] ?? [];
$ids = array_map(fn($it)=>$it['meal_id'], $cart);
$mealsIndex = [];
if ($ids) {
  $in = implode(',', array_fill(0, count($ids), '?'));
  $stmt = $pdo->prepare("SELECT id, name FROM meals WHERE id IN ($in)");
  $stmt->execute($ids);
  foreach ($stmt as $row) { $mealsIndex[$row['id']] = $row['name']; }
}
$subtotal = 0;
foreach ($cart as $it) $subtotal += $it['quantity'] * $it['unit_price'];
?>
<!doctype html><html><head><meta charset="utf-8"><title>Cart</title>
<link rel="stylesheet" href="assets/css/style.css"></head><body>
<?php render_nav(); ?>
<div class="container">
  <h1>Your Cart</h1>
  <?php if (!$cart): ?>
    <p>Your cart is empty.</p>
  <?php else: ?>
    <table>
      <thead><tr><th>Meal</th><th>Qty</th><th>Unit</th><th>Total</th></tr></thead>
      <tbody>
      <?php foreach ($cart as $it): ?>
        <tr>
          <td><?= h($mealsIndex[$it['meal_id']] ?? 'Meal #'.$it['meal_id']) ?></td>
          <td><?= (int)$it['quantity'] ?></td>
          <td><?= mk($it['unit_price']) ?></td>
          <td><?= mk($it['quantity']*$it['unit_price']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
      <tfoot><tr><td colspan="3">Subtotal</td><td><?= mk($subtotal) ?></td></tr></tfoot>
    </table>
    <a class="btn" href="checkout.php">Proceed to checkout</a>
  <?php endif; ?>
</div>
</body></html>