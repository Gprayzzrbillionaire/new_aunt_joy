<?php
require 'config/db.php'; require 'includes/auth.php'; require 'includes/helpers.php'; require 'includes/navigation.php';
?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Aunt Joy Restaurant</title>
<link rel="stylesheet" href="assets/css/modern.css">
</head><body>
<?php render_nav(); ?>
<div class="container">
  <div class="card" style="text-align: center; margin: 4rem auto; max-width: 600px;">
    <h1>Welcome to Aunt Joy Restaurant</h1>
    <p>Experience the finest dining in Mzuzu with our delicious meals and convenient online ordering system.</p>
    <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 2rem;">
      <a href="menu.php" class="btn">View Menu</a>
      <a href="register.php" class="btn" style="background: transparent; border: 1px solid var(--accent-primary);">Get Started</a>
    </div>
  </div>
  <div class="grid">
    <div class="card">
      <h3>🍽️ Fresh Meals</h3>
      <p>Prepared daily with the finest ingredients</p>
    </div>
    <div class="card">
      <h3>🚚 Fast Delivery</h3>
      <p>Quick delivery throughout Mzuzu</p>
    </div>
    <div class="card">
      <h3>📱 Easy Ordering</h3>
      <p>Simple online ordering system</p>
    </div>
  </div>
</div>
<footer>&copy; <?= date('Y') ?> Aunt Joy Restaurant, Mzuzu</footer>
</body></html>