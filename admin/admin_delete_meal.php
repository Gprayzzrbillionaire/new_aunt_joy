<?php
require '../config/db.php'; require '../includes/auth.php'; require '../includes/rbac.php';
require_any_role(['admin']);
$pdo = db();
$id = (int)($_POST['id'] ?? 0);
$del = $pdo->prepare("DELETE FROM meals WHERE id=?");
$del->execute([$id]);
header('Location: admin_meals.php');