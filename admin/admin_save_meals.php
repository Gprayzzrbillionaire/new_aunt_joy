<?php
require '../config/db.php'; require '../includes/auth.php'; require '../includes/rbac.php';
require_any_role(['admin']);
$pdo = db();

$name = trim($_POST['name'] ?? '');
$desc = trim($_POST['description'] ?? '');
$price = (float)($_POST['price'] ?? 0);
$catId = (int)($_POST['category_id'] ?? 0);
$stock = (int)($_POST['in_stock'] ?? 1);
$imagePath = null;

if (!empty($_FILES['image']['name'])) {
  $okTypes = ['image/jpeg','image/png'];
  if (in_array($_FILES['image']['type'], $okTypes, true) && $_FILES['image']['size'] <= 2_000_000) {
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $fname = '../assets/images/' . uniqid('meal_', true) . '.' . $ext;
    move_uploaded_file($_FILES['image']['tmp_name'], $fname);
    $imagePath = $fname;
  }
}

$stmt = $pdo->prepare("INSERT INTO meals (category_id, name, description, price, image_path, in_stock) VALUES (?,?,?,?,?,?)");
$stmt->execute([$catId, $name, $desc, $price, $imagePath, $stock]);

header('Location: admin_meals.php');