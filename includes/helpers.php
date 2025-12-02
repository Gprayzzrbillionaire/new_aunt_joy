<?php
// public/helpers.php
function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function mk($n){ return 'MK ' . number_format((float)$n, 2); }
function valid_phone(string $p): bool { return (bool)preg_match('/^[0-9+\-\s]{6,}$/', $p); }
function current_user_role(): string {
  return $_SESSION['user']['role'] ?? 'guest';
}
function is_admin(): bool {
  return current_user_role() === 'admin';
}

function is_manager(): bool {
  return current_user_role() === 'manager';
}

function is_sales(): bool {
  return current_user_role() === 'sales';
}