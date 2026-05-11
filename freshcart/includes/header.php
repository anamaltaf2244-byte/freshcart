<?php
require_once __DIR__ . '/functions.php';
$current = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= isset($pageTitle) ? e($pageTitle).' | FreshCart' : 'FreshCart - Fresh Groceries Delivered' ?></title>
<meta name="description" content="FreshCart - Your one-stop digital grocery store.">
<link rel="stylesheet" href="<?= baseUrl('assets/css/style.css') ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script>const BASE_URL = '<?= baseUrl('') ?>';</script>
</head>
<body>
<nav class="navbar">
  <div class="container nav-inner">
    <a href="<?= baseUrl('index.php') ?>" class="logo"><i class="fas fa-leaf"></i> FreshCart</a>

    <!-- SEARCH BAR -->
    <form action="<?= baseUrl('products.php') ?>" method="get" class="nav-search" style="flex:1;max-width:360px;margin:0 16px;display:flex">
      <input type="text" name="search" placeholder="Search products..." value="<?= e($_GET['search']??'') ?>"
        style="flex:1;padding:8px 12px;border:1px solid #ddd;border-radius:6px 0 0 6px;outline:none">
      <button type="submit" style="padding:8px 14px;background:var(--green);color:#fff;border:none;border-radius:0 6px 6px 0;cursor:pointer">
        <i class="fas fa-search"></i>
      </button>
    </form>

    <ul class="nav-links">
      <li><a href="<?= baseUrl('index.php') ?>" class="<?= $current==='index.php'?'active':'' ?>">Home</a></li>
      <li><a href="<?= baseUrl('products.php') ?>" class="<?= $current==='products.php'?'active':'' ?>">Products</a></li>
      <li><a href="<?= baseUrl('about.php') ?>" class="<?= $current==='about.php'?'active':'' ?>">About</a></li>
      <li><a href="<?= baseUrl('contact.php') ?>" class="<?= $current==='contact.php'?'active':'' ?>">Contact</a></li>
      <li><a href="<?= baseUrl('feedback.php') ?>" class="<?= $current==='feedback.php'?'active':'' ?>">Feedback</a></li>
      <?php if (isLoggedIn()): ?>
        <li><a href="<?= baseUrl('profile.php') ?>" class="<?= $current==='profile.php'?'active':'' ?>"><i class="fas fa-user"></i> <?= e($_SESSION['user_name']) ?></a></li>
        <li><a href="<?= baseUrl('logout.php') ?>"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
      <?php else: ?>
        <li><a href="<?= baseUrl('auth.php') ?>" class="btn btn-primary btn-sm"><i class="fas fa-sign-in-alt"></i> Login</a></li>
      <?php endif; ?>
    </ul>
    <div class="nav-actions">
      <a href="<?= baseUrl('cart.php') ?>" class="cart-btn">
        <i class="fas fa-shopping-cart"></i>
        <span class="cart-count"><?= cartCount($pdo) ?></span>
      </a>
      <button class="menu-toggle" aria-label="Menu"><i class="fas fa-bars"></i></button>
    </div>
  </div>
</nav>
<main>
