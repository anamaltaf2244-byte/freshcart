<?php
$pageTitle='Dashboard';
require __DIR__ . '/_layout_top.php';
$stats = [
  'products'=>(int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn(),
  'orders'=>(int)$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
  'users'=>(int)$pdo->query('SELECT COUNT(*) FROM users WHERE role="user"')->fetchColumn(),
  'revenue'=>(float)$pdo->query('SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE status<>"cancelled"')->fetchColumn(),
];
$recent = $pdo->query('SELECT o.*, u.name FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC LIMIT 6')->fetchAll();
?>
<div class="admin-head"><h1>Dashboard</h1><p>Welcome back, <?= e($_SESSION['user_name']) ?>!</p></div>
<div class="stats-grid">
  <div class="stat-card"><div class="stat-icon"><i class="fas fa-box"></i></div><div><h3><?= $stats['products'] ?></h3><p>Total Products</p></div></div>
  <div class="stat-card"><div class="stat-icon"><i class="fas fa-shopping-cart"></i></div><div><h3><?= $stats['orders'] ?></h3><p>Total Orders</p></div></div>
  <div class="stat-card"><div class="stat-icon"><i class="fas fa-users"></i></div><div><h3><?= $stats['users'] ?></h3><p>Customers</p></div></div>
  <div class="stat-card"><div class="stat-icon"><i class="fas fa-coins"></i></div><div><h3>Rs. <?= number_format($stats['revenue']) ?></h3><p>Revenue</p></div></div>
</div>
<h2 style="margin-bottom:14px">Recent Orders</h2>
<?php if (!$recent): ?><p style="color:var(--muted)">No orders yet.</p>
<?php else: ?>
<table class="tbl">
  <tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr>
  <?php foreach($recent as $o): ?>
    <tr><td>#<?= $o['id'] ?></td><td><?= e($o['name']) ?></td><td>Rs. <?= number_format($o['total_amount']) ?></td>
    <td><span class="badge <?= e($o['status']) ?>"><?= e(ucfirst($o['status'])) ?></span></td>
    <td><?= date('d M, h:i A', strtotime($o['created_at'])) ?></td></tr>
  <?php endforeach; ?>
</table>
<?php endif; ?>
<?php require __DIR__ . '/_layout_bottom.php'; ?>
