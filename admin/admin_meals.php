<?php
require '../config/db.php'; require '../includes/auth.php'; require '../includes/rbac.php'; require '../includes/helpers.php'; require '../includes/navigation.php';
require_any_role(['admin']);
$pdo = db();
$cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$meals = $pdo->query("SELECT m.*, c.name AS category FROM meals m JOIN categories c ON c.id=c.id ORDER BY m.created_at DESC")->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Meals</title>
<link rel="stylesheet" href="../assets/css/style.css"></head><body>
<?php render_nav(); ?>
<div class="container">
  <h1>Manage Meals</h1>
  <form method="post" action="admin_save_meal.php" enctype="multipart/form-data">
    <h3>Create / Update Meal</h3>
    <input type="hidden" name="id" value="">
    <label>Name <input name="name" required></label>
    <label>Description <input name="description"></label>
    <label>Price <input name="price" type="number" step="0.01" min="0" required></label>
    <label>Category
      <select name="category_id" required>
        <?php foreach($cats as $c): ?><option value="<?= (int)$c['id'] ?>"><?= h($c['name']) ?></option><?php endforeach; ?>
      </select>
    </label>
    <label>In stock
      <select name="in_stock"><option value="1">Yes</option><option value="0">No</option></select>
    </label>
    <label>Image (optional) <input type="file" name="image"></label>
    <button type="submit">Save</button>
  </form>

  <h3>Existing Meals</h3>
  <table><thead><tr><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead><tbody>
    <?php foreach($meals as $m): ?>
      <tr>
        <td><?= h($m['name']) ?></td>
        <td><?= h($m['category']) ?></td>
        <td><?= mk($m['price']) ?></td>
        <td><?= $m['in_stock'] ? 'In stock' : 'Out of stock' ?></td>
        <td>
          <form method="post" action="admin_delete_meal.php" style="display:inline">
            <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
            <button type="submit">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody></table>
</div>
</body></html>