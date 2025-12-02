<?php
// public/auth.php
require_once __DIR__ . '/../config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    // Harden before session_start()
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');

    // Only set secure cookies if HTTPS is active
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
               || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
    ini_set('session.cookie_secure', $isHttps ? '1' : '0');

    session_start();
}

function get_role_id(string $roleName): ?int {
  $pdo = db();
  $stmt = $pdo->prepare("SELECT id FROM roles WHERE name = ?");
  $stmt->execute([$roleName]);
  $row = $stmt->fetch();
  return $row ? (int)$row['id'] : null;
}

function admin_exists(): bool {
  $pdo = db();
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM users u JOIN roles r ON r.id=u.role_id WHERE r.name='admin'");
  $stmt->execute();
  return (bool)$stmt->fetchColumn();
}

// In auth.php
function login(string $email, string $password): bool {
    $pdo = db();
    $stmt = $pdo->prepare("
        SELECT u.id, u.name, u.password_hash, u.is_active, r.name AS role_name
        FROM users u
        JOIN roles r ON r.id = u.role_id
        WHERE u.email = :e AND u.is_active = 1
        LIMIT 1
    ");
    $stmt->execute(['e' => $email]);
    $u = $stmt->fetch();

    if (!$u || !password_verify($password, $u['password_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    session_unset();
    $_SESSION = [];

    $_SESSION['user'] = [
        'id'   => (int)$u['id'],
        'name' => $u['name'],
        'role' => $u['role_name'],
    ];
    $_SESSION['fp'] = hash('sha256', ($_SERVER['HTTP_USER_AGENT'] ?? '') . '|' . (explode('.', $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0')[0] ?? ''));
    $_SESSION['issued_at'] = time();

    return true;
}

function logout(): void {
    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION = [];
        session_unset();
        session_destroy();
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
}

function user(): ?array {
    if (empty($_SESSION['user']) || !is_array($_SESSION['user'])) {
        return null;
    }

    // Optional: fingerprint check
    if (!empty($_SESSION['fp'])) {
        $currentFp = hash('sha256', ($_SERVER['HTTP_USER_AGENT'] ?? '') . '|' . (explode('.', $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0')[0] ?? ''));
        if (!hash_equals($_SESSION['fp'], $currentFp)) {
            // Fingerprint mismatch -> force logout
            unset($_SESSION['user'], $_SESSION['fp']);
            return null;
        }
    }

    $sessionUser = $_SESSION['user'];

    $pdo = db();
    $stmt = $pdo->prepare("
        SELECT u.id, u.name, r.name AS role
        FROM users u
        JOIN roles r ON r.id = u.role_id
        WHERE u.id = ? AND u.is_active = 1
        LIMIT 1
    ");
    $stmt->execute([(int)$sessionUser['id']]);
    $dbUser = $stmt->fetch();

    if (!$dbUser) {
        unset($_SESSION['user']);
        return null;
    }

    // If DB role/name changed, update session to canonical values
    if ($dbUser['role'] !== $sessionUser['role'] || $dbUser['name'] !== $sessionUser['name']) {
        $_SESSION['user'] = [
            'id'   => (int)$dbUser['id'],
            'name' => $dbUser['name'],
            'role' => $dbUser['role'],
        ];
    }

    return $_SESSION['user'];
}

function register(string $name, string $email, string $password, string $password_confirm): ?string {
    if (strlen($password) < 6) return 'Password must be at least 6 characters';
    if ($password !== $password_confirm) return 'Passwords do not match';

    $pdo = db();
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :e LIMIT 1");
    $stmt->execute(['e' => $email]);
    if ($stmt->fetch()) return 'Email already registered';

    $roleId = get_role_id('customer') ?? 1;

   if (getenv('APP_INSTALL_MODE') === '1') {
      $pdo = db();
      $count = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
      if ($count === 0) {
          $adminRoleId = get_role_id('admin');
          if ($adminRoleId) $roleId = $adminRoleId;
      }
    }


    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("
        INSERT INTO users (name, email, password_hash, role_id, is_active)
        VALUES (:n, :e, :p, :r, 1)
    ");
    $stmt->execute(['n' => $name, 'e' => $email, 'p' => $hash, 'r' => $roleId]);
    return null;
}

function get_all_users(): array {
  $pdo = db();
  return $pdo->query("SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON r.id=u.role_id ORDER BY u.created_at DESC")->fetchAll();
}

function get_user_by_id(int $id): ?array {
  $pdo = db();
  $stmt = $pdo->prepare("SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON r.id=u.role_id WHERE u.id=?");
  $stmt->execute([$id]);
  return $stmt->fetch() ?: null;
}

function update_user(int $id, string $name, string $email, int $role_id, int $is_active): bool {
  $pdo = db();
  $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, role_id=?, is_active=? WHERE id=?");
  return $stmt->execute([$name, $email, $role_id, $is_active, $id]);
}

function delete_user(int $id): bool {
  $pdo = db();
  $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
  return $stmt->execute([$id]);
}

function get_all_roles(): array {
  $pdo = db();
  return $pdo->query("SELECT * FROM roles ORDER BY name")->fetchAll();
}

function get_system_stats(): array {
  $pdo = db();
  $users = $pdo->query("SELECT COUNT(*) as count FROM users")->fetch()['count'];
  $orders = $pdo->query("SELECT COUNT(*) as count FROM orders")->fetch()['count'];
  $meals = $pdo->query("SELECT COUNT(*) as count FROM meals")->fetch()['count'];
  $revenue = $pdo->query("SELECT COALESCE(SUM(total), 0) as total FROM orders")->fetch()['total'];
  return ['users'=>$users, 'orders'=>$orders, 'meals'=>$meals, 'revenue'=>$revenue];
}