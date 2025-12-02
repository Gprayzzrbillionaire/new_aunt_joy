<?php
require 'includes/auth.php'; require 'includes/rbac.php'; require 'includes/csrf.php'; require 'includes/helpers.php'; require 'includes/navigation.php';
require_not_any_role(['admin', 'manager', 'sales']);
$cart = $_SESSION['cart'] ?? [];
?>
<!doctype html><html><head><meta charset="utf-8"><title>Checkout</title>
<link rel="stylesheet" href="assets/css/style.css"></head><body>
<?php render_nav(); ?>
<div class="container">
  <h1>Checkout</h1>
  <?php if (!$cart): ?><p>Cart is empty.</p><?php else: ?>
  <form method="post" action="place_order.php">
    <input type="hidden" name="token" value="<?= csrf_token() ?>">
    <label>Delivery address (Mzuzu)
      <input name="delivery_address" required maxlength="255">
    </label>
    <label>Contact number
      <input name="contact_number" required pattern="^[0-9+\-\s]{6,}$">
    </label>
    <button type="submit">Place order</button>
  </form>
  <?php endif; ?>
</div>
</body></html>