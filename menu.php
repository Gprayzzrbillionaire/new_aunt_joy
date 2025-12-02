<?php
require 'config/db.php'; require 'includes/auth.php'; require 'includes/rbac.php'; require 'includes/helpers.php'; require 'includes/navigation.php';
require_not_any_role(['admin', 'manager', 'sales']);
$pdo = db();
$q = $_GET['q'] ?? '';
$cat = $_GET['cat'] ?? '';
$cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

$sql = "SELECT m.*, c.name AS category FROM meals m JOIN categories c ON c.id=m.category_id WHERE m.in_stock=1";
$params = [];
if ($cat !== '') { $sql .= " AND m.category_id = :cid"; $params['cid'] = (int)$cat; }
if ($q !== '') { $sql .= " AND (m.name LIKE :q OR m.description LIKE :q)"; $params['q'] = "%$q%"; }
$stmt = $pdo->prepare($sql." ORDER BY m.name");
$stmt->execute($params);
$meals = $stmt->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Menu</title>
<link rel="stylesheet" href="assets/css/style.css"></head><body>
<?php render_nav(); ?>
<div class="container">
  <h1>Menu</h1>
  <form method="get">
    <input type="search" name="q" value="<?= h($q) ?>" placeholder="Search meals...">
    <select name="cat">
      <option value="">All categories</option>
      <?php foreach($cats as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= ($cat==$c['id']?'selected':'') ?>><?= h($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Filter</button>
  </form>
  <div class="grid">
    <?php foreach($meals as $m): ?>
      <div class="card">
        <img src="<?= h($m['image_path'] ?: 'assets/images/placeholder.jpg') ?>" alt="<?= h($m['name']) ?>" style="width:100%;height:160px;object-fit:cover">
        <h3><?= h($m['name']) ?></h3>
        <p><?= h($m['description']) ?></p>
        <strong><?= mk($m['price']) ?></strong>
        <form method="post" action="add_to_cart.php">
          <input type="hidden" name="meal_id" value="<?= (int)$m['id'] ?>">
          <input type="hidden" name="unit_price" value="<?= (float)$m['price'] ?>">
          <input type="number" name="quantity" value="1" min="1">
          <button type="submit">Add to cart</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</div>
</body></html>