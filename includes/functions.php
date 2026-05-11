<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../config/db.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function isLoggedIn() { return isset($_SESSION['user_id']); }
function isAdmin() { return isLoggedIn() && ($_SESSION['role'] ?? '') === 'admin'; }

function requireLogin() {
    if (!isLoggedIn()) { header('Location: ' . baseUrl('login.php')); exit; }
}
function requireAdmin() {
    if (!isAdmin()) { header('Location: ' . baseUrl('admin/login.php')); exit; }
}

function baseUrl($path = '') {
    $scriptDir = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    // climb out of /admin if needed
    if (preg_match('#/admin$#', $scriptDir)) $scriptDir = preg_replace('#/admin$#', '', $scriptDir);
    if (preg_match('#/api$#', $scriptDir))   $scriptDir = preg_replace('#/api$#', '', $scriptDir);
    return ($scriptDir ?: '') . '/' . ltrim($path, '/');
}

function cartCount($pdo) {
    if (!isLoggedIn()) return 0;
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity),0) FROM cart WHERE user_id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return (int)$stmt->fetchColumn();
}

function cartItems($pdo) {
    if (!isLoggedIn()) return [];
    $stmt = $pdo->prepare('SELECT c.id AS cart_id, c.quantity, p.* FROM cart c JOIN products p ON p.id = c.product_id WHERE c.user_id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetchAll();
}

function cartTotal($items) {
    $t = 0; foreach ($items as $i) $t += $i['price'] * $i['quantity']; return $t;
}

function flash($key, $val = null) {
    if ($val !== null) { $_SESSION['_flash'][$key] = $val; return; }
    if (isset($_SESSION['_flash'][$key])) { $v = $_SESSION['_flash'][$key]; unset($_SESSION['_flash'][$key]); return $v; }
    return null;
}
