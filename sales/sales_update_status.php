<?php
require '../config/db.php'; require '../includes/auth.php'; require '../includes/rbac.php';
require_any_role(['sales','admin']);
$pdo = db();
$orderId = (int)($_POST['order_id'] ?? 0);
$new = $_POST['status'] ?? '';
$valid = ['Pending','Preparing','Out for Delivery','Delivered','Cancelled'];
if (!in_array($new, $valid, true)) { http_response_code(400); exit('Invalid status'); }

$oldStmt = $pdo->prepare("SELECT status FROM orders WHERE id=?"); $oldStmt->execute([$orderId]); $old = $oldStmt->fetchColumn();
$upd = $pdo->prepare("UPDATE orders SET status=? WHERE id=?"); $upd->execute([$new, $orderId]);
$hist = $pdo->prepare("INSERT INTO order_status_history (order_id, changed_by, old_status, new_status) VALUES (?,?,?,?)");
$hist->execute([$orderId, user()['id'], $old, $new]);

header('Location: sales_orders.php');