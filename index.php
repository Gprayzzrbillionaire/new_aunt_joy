<?php
require 'config/db.php'; require 'includes/auth.php'; require 'includes/helpers.php'; require 'includes/navigation.php';
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><title>Aunt Joy</title>
<link rel="stylesheet" href="assets/css/style.css">
</head><body>
<?php render_nav(); ?>
<div class="container">
  <h1>Welcome to Aunt Joy Restaurant</h1>
  <p>Order your favorite meals online and enjoy delivery within Mzuzu.</p>
</div>
<footer>&copy; <?= date('Y') ?> Aunt Joy Restaurant, Mzuzu</footer>
</body></html>