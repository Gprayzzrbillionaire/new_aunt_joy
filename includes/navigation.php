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
   echo '<header><nav>';
   foreach ($links as $link) {
      echo '<a href="' . h($link['href']) . '">' . h($link['label']) . '</a>';
    }
   $user = user();
  if ($user) {
      echo '<span style="font-weight: bold;">' . h(ucfirst($user['role'])) . ' • ' . h($user['name']) . '</span> ';
      echo '<a href="logout.php">Logout</a>';
    
   } else {
      echo '<a href="login.php">Login</a> <a href="register.php">Register</a>';
   }
    echo '</nav></header>';
  
}
