<?php
require '../config/db.php'; require '../includes/auth.php'; require '../includes/rbac.php'; require '../includes/helpers.php'; require '../includes/navigation.php';
require_any_role(['manager','admin']);
$pdo = db();
$m = (int)($_GET['month'] ?? date('n'));
$y = (int)($_GET['year'] ?? date('Y'));

$sum = $pdo->prepare("SELECT COUNT(*) AS orders_count, COALESCE(SUM(total),0) AS total_revenue FROM orders WHERE MONTH(created_at)=:m AND YEAR(created_at)=:y");
$sum->execute(['m'=>$m,'y'=>$y]); $summary = $sum->fetch();

$best = $pdo->prepare("
  SELECT meals.name, SUM(oi.quantity) AS qty
  FROM order_items oi 
  JOIN meals ON meals.id=oi.meal_id 
  JOIN orders o ON o.id=oi.order_id
  WHERE MONTH(o.created_at)=:m AND YEAR(o.created_at)=:y
  GROUP BY meals.name ORDER BY qty DESC LIMIT 10");
$best->execute(['m'=>$m,'y'=>$y]); $bestSellers = $best->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Manager Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css"></head><body>
<?php render_nav(); ?>
<div class="container">
  <h1>Sales Analytics</h1>
  <p style="color: var(--text-light);">Monthly performance reports and insights</p>
  <form method="get">
    <label>Month <input type="number" name="month" min="1" max="12" value="<?= (int)$m ?>"></label>
    <label>Year <input type="number" name="year" min="2000" max="2100" value="<?= (int)$y ?>"></label>
    <button type="submit">Apply</button>
  </form>

  <div class="grid" style="margin-top:1rem">
    <div class="card"><h3>Total Revenue</h3><p><?= mk($summary['total_revenue']) ?></p></div>
    <div class="card"><h3>Orders Count</h3><p><?= (int)$summary['orders_count'] ?></p></div>
  </div>

  <h3>Best Sellers</h3>
  <table>
    <thead><tr><th>Meal</th><th>Quantity</th></tr></thead>
    <tbody>
      <?php foreach($bestSellers as $r): ?>
        <tr><td><?= h($r['name']) ?></td><td><?= (int)$r['qty'] ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <p>
    <a class="btn" href="manager_export_csv.php?month=<?= (int)$m ?>&year=<?= (int)$y ?>">Export CSV (Excel)</a>
    <a class="btn" href="manager_export_print.php?month=<?= (int)$m ?>&year=<?= (int)$y ?>" target="_blank">Print PDF</a>
  </p>
</div>
</body></html>