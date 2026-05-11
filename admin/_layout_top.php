<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$current = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= isset($pageTitle)?e($pageTitle):'Admin' ?> | FreshCart Admin</title>
<link rel="stylesheet" href="<?= baseUrl('assets/css/style.css') ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script>const BASE_URL='<?= baseUrl('') ?>';</script>
</head>
<body>
<div class="admin-wrap">
  <aside class="sidebar">
    <h2><i class="fas fa-leaf"></i> FreshCart</h2>
    <a href="<?= baseUrl('admin/index.php') ?>"      class="<?= $current==='index.php'?'active':'' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="<?= baseUrl('admin/products.php') ?>"   class="<?= $current==='products.php'?'active':'' ?>"><i class="fas fa-box"></i> Products</a>
    <a href="<?= baseUrl('admin/categories.php') ?>" class="<?= $current==='categories.php'?'active':'' ?>"><i class="fas fa-tags"></i> Categories</a>
    <a href="<?= baseUrl('admin/orders.php') ?>"     class="<?= $current==='orders.php'?'active':'' ?>"><i class="fas fa-shopping-cart"></i> Orders</a>
    <a href="<?= baseUrl('admin/users.php') ?>"      class="<?= $current==='users.php'?'active':'' ?>"><i class="fas fa-users"></i> Users</a>
    <a href="<?= baseUrl('index.php') ?>"><i class="fas fa-store"></i> Visit Store</a>
    <a href="<?= baseUrl('logout.php') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </aside>
  <main class="admin-main">
