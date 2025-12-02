<?php
require 'config/db.php'; require 'includes/auth.php'; require 'includes/rbac.php'; require 'includes/csrf.php'; require 'includes/helpers.php'; require 'includes/navigation.php';
require_not_any_role(['admin', 'manager', 'sales']);
csrf_check($_POST['token'] ?? '');
$addr = trim($_POST['delivery_address'] ?? '');
$phone = trim($_POST['contact_number'] ?? '');
if ($addr==='' || mb_strlen($addr)>255 || !valid_phone($phone)) { http_response_code(422); exit('Invalid input'); }

$cart = $_SESSION['cart'] ?? [];
if (!$cart) { header('Location: cart.php'); exit; }

$pdo = db();
$pdo->beginTransaction();
try {
  $subtotal = 0.0; foreach ($cart as $it) { $subtotal += $it['quantity']*$it['unit_price']; }
  $delivery = 0.00; $total = $subtotal + $delivery;
  $code = 'AJ-' . date('Y') . '-' . str_pad((string)random_int(1,999999), 6, '0', STR_PAD_LEFT);

  $ins = $pdo->prepare("INSERT INTO orders (customer_id, order_code, delivery_address, contact_number, status, subtotal, delivery_fee, total) VALUES (?,?,?,?, 'Pending',?,?,?)");
  $ins->execute([user()['id'], $code, $addr, $phone, $subtotal, $delivery, $total]);
  $orderId = (int)$pdo->lastInsertId();

  $oi = $pdo->prepare("INSERT INTO order_items (order_id, meal_id, quantity, unit_price, line_total) VALUES (?,?,?,?,?)");
  foreach ($cart as $it) {
    $oi->execute([$orderId, $it['meal_id'], $it['quantity'], $it['unit_price'], $it['quantity']*$it['unit_price']]);
  }
  $pdo->commit();
  $_SESSION['cart'] = [];
} catch (Throwable $e) { $pdo->rollBack(); http_response_code(500); exit('Order failed'); }
?>
<!doctype html><html><head><meta charset="utf-8"><title>Order Confirmed</title>
<link rel="stylesheet" href="assets/css/style.css"></head><body>
<?php render_nav(); ?>
<div class="container">
  <h1>Order confirmed</h1>
  <p>Your order code is <strong><?= h($code) ?></strong>.</p>
  <p>Total: <?= mk($total) ?></p>
</div>
</body></html>