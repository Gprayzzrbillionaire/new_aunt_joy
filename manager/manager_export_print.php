<?php
require '../config/db.php'; require '../includes/auth.php'; require '../includes/rbac.php'; require '../includes/helpers.php';
require_any_role(['manager','admin']);
$pdo = db();
$m = (int)($_GET['month'] ?? date('n'));
$y = (int)($_GET['year'] ?? date('Y'));

$sum = $pdo->prepare("SELECT COUNT(*) AS orders_count, COALESCE(SUM(total),0) AS total_revenue FROM orders WHERE MONTH(created_at)=:m AND YEAR(created_at)=:y");
$sum->execute(['m'=>$m,'y'=>$y]); $summary = $sum->fetch();
$best = $pdo->prepare("
  SELECT meals.name, SUM(oi.quantity) AS qty
  FROM order_items oi JOIN meals ON meals.id=oi.meal_id JOIN orders o ON o.id=oi.order_id
  WHERE MONTH(o.created_at)=:m AND YEAR(o.created_at)=:y
  GROUP BY meals.name ORDER BY qty DESC");
$best->execute(['m'=>$m,'y'=>$y]); $bestSellers = $best->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Printable Report</title>
<link rel="stylesheet" href="../assets/css/print.css"></head>
<body onload="window.print()">
  <h1>Aunt Joy Sales Report</h1>
  <p><strong>Month:</strong> <?= (int)$m ?> <strong>Year:</strong> <?= (int)$y ?></p>
  <table>
    <tr><th>Total Revenue</th><td><?= mk($summary['total_revenue']) ?></td></tr>
    <tr><th>Orders Count</th><td><?= (int)$summary['orders_count'] ?></td></tr>
  </table>
  <h3>Best Sellers</h3>
  <table>
    <thead><tr><th>Meal</th><th>Quantity</th></tr></thead>
    <tbody>
      <?php foreach($bestSellers as $r): ?>
        <tr><td><?= h($r['name']) ?></td><td><?= (int)$r['qty'] ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body></html>