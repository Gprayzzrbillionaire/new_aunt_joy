<?php
require '../config/db.php'; require '../includes/auth.php'; require '../includes/rbac.php';
require_any_role(['manager','admin']);
$pdo = db();
$m = (int)($_GET['month'] ?? date('n'));
$y = (int)($_GET['year'] ?? date('Y'));

header('Content-Type: text/csv; charset=utf-8');
header("Content-Disposition: attachment; filename=AuntJoy_Report_${m}_${y}.csv");
$out = fopen('php://output', 'w');

$sum = $pdo->prepare("SELECT COUNT(*) AS orders_count, COALESCE(SUM(total),0) AS total_revenue FROM orders WHERE MONTH(created_at)=:m AND YEAR(created_at)=:y");
$sum->execute(['m'=>$m,'y'=>$y]); $summary = $sum->fetch();

fputcsv($out, ['Aunt Joy Sales Report', "Month $m", "Year $y"]);
fputcsv($out, ['Total Revenue', $summary['total_revenue']]);
fputcsv($out, ['Orders Count', $summary['orders_count']]);
fputcsv($out, []);
fputcsv($out, ['Best Sellers']);
fputcsv($out, ['Meal','Quantity']);

$best = $pdo->prepare("
  SELECT meals.name, SUM(oi.quantity) AS qty
  FROM order_items oi 
  JOIN meals ON meals.id=oi.meal_id 
  JOIN orders o ON o.id=oi.order_id
  WHERE MONTH(o.created_at)=:m AND YEAR(o.created_at)=:y
  GROUP BY meals.name ORDER BY qty DESC");
$best->execute(['m'=>$m,'y'=>$y]);
foreach ($best as $row) { fputcsv($out, [$row['name'], $row['qty']]); }
fclose($out);