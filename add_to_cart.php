<?php
require 'includes/auth.php'; require 'includes/rbac.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: menu.php'); exit; }
require_not_any_role(['admin', 'manager', 'sales']);
$mealId = (int)($_POST['meal_id'] ?? 0);
$qty = max(1, (int)($_POST['quantity'] ?? 1));
$price = (float)($_POST['unit_price'] ?? 0);

$_SESSION['cart'] = $_SESSION['cart'] ?? [];
$found = false;
foreach ($_SESSION['cart'] as &$it) {
  if ($it['meal_id'] === $mealId) { $it['quantity'] += $qty; $found = true; break; }
}
unset($it);
if (!$found) $_SESSION['cart'][] = ['meal_id'=>$mealId, 'quantity'=>$qty, 'unit_price'=>$price];
header('Location: cart.php');