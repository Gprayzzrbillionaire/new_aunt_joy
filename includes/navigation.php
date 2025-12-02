<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';

function navigation_links(): array {
  

  $user = user(); // Get the logged-in user's information from your authentication system

  $role = $user ? strtolower($user['role']) : '';
 
  if ($role === 'admin') {
    $links[] = ['href' => 'admin_dashboard.php', 'label' => 'Home'];
    $links[] = ['href' => 'manager_dashboard.php', 'label' => 'Reports'];
    $links[] = ['href' => 'sales_orders.php', 'label' => 'Orders'];
    $links[] = ['href' => 'admin_settings.php', 'label' => 'Settings'];
  } elseif ($role === 'manager') {
    $links[] = ['href' => 'manager_dashboard.php', 'label' => 'Reports'];
  } elseif ($role === 'sales') {
    $links[] = ['href' => 'sales_orders.php', 'label' => 'Orders'];
  }else{
    // Regular user links can be added here if needed
    $links = [
    ['href' => 'index.php', 'label' => 'Home'],
    ['href' => 'menu.php', 'label' => 'Menu'],
    ['href' => 'cart.php', 'label' => 'Cart'],
  ];
  }

  return $links;
}

function render_nav(): void {
  $links = navigation_links();
  $user = user();
  
  echo '<nav class="nav">';
  echo '<div class="nav-container">';
  echo '<a href="index.php" class="nav-brand">Aunt Joy</a>';
  echo '<ul class="nav-links">';
  
  foreach ($links as $link) {
    echo '<li><a href="' . h($link['href']) . '">' . h($link['label']) . '</a></li>';
  }
  
  if ($user) {
    echo '<li><span style="color: var(--text-secondary);">' . h(ucfirst($user['role'])) . ' • ' . h($user['name']) . '</span></li>';
    echo '<li><a href="logout.php">Logout</a></li>';
  } else {
    echo '<li><a href="login.php">Login</a></li>';
    echo '<li><a href="register.php">Register</a></li>';
  }
  
  echo '</ul>';
  echo '</div>';
  echo '</nav>';
}
