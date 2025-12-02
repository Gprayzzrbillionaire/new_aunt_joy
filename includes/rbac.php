<?php
// public/rbac.php
// includes/rbac.php
require_once __DIR__ . '/auth.php';

function require_login(): array {
    $u = user();
    if (!$u) {
        header('Location: login.php');
        exit;
    }
    return $u;
}

function require_role(string $role): array {
    $u = require_login();
    if ($u['role'] !== $role) {
        header('Location: index.php');
        exit;
    }
    return $u;
}

function require_not_role(string $role): array {
    $u = require_login();
    if ($u['role'] === $role) {
        header('Location: index.php');
        exit;
    }
    return $u;
}

function require_any_role(array $roles): array {
    $u = require_login();
    if (!in_array($u['role'], $roles, true)) {
        header('Location: index.php');
        exit;
    }
    return $u;
}

function require_not_any_role(array $roles): array {
    $u = require_login();
    if (in_array($u['role'], $roles, true)) {
        header('Location: index.php');
        exit;
    }
    return $u;
}