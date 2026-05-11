<?php
$pageTitle='Dashboard';
require __DIR__ . '/_layout_top.php';

$stats = [
  'products' => (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn(),
  'orders'   => (int)$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
  'users'    => (int)$pdo->query('SELECT COUNT(*) FROM users WHERE role="user"')->fetchColumn(),
  'revenue'  => (float)$pdo->query('SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE status<>"cancelled"')->fetchColumn(),
];

$byStatus = [];
foreach ($pdo->query('SELECT status, COUNT(*) c FROM orders GROUP BY status') as $r) {
  $byStatus[$r['status']] = (int)$r['c'];
}
foreach (['pending','processing','shipped','delivered','cancelled'] as $s) {
  $byStatus[$s] = $byStatus[$s] ?? 0;
}

$recent     = $pdo->query('SELECT o.*, u.name FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC LIMIT 6')->fetchAll();
$recentUsers= $pdo->query('SELECT id,name,email,created_at FROM users WHERE role="user" ORDER BY id DESC LIMIT 5')->fetchAll();
$lowStock   = $pdo->query('SELECT id,name,stock,unit FROM products WHERE stock<=5 ORDER BY stock ASC LIMIT 5')->fetchAll();
?>
<div class="admin-head"><h1>Dashboard</h1><p>Welcome back, <?= e($_SESSION['user_name']) ?>!</p></div>

<div class="stats-grid">
  <div class="stat-card"><div class="stat-icon"><i class="fas fa-box"></i></div><div><h3><?= $stats['products'] ?></h3><p>Total Products</p></div></div>
  <div class="stat-card"><div class="stat-icon"><i class="fas fa-shopping-cart"></i></div><div><h3><?= $stats['orders'] ?></h3><p>Total Orders</p></div></div>
  <div class="stat-card"><div class="stat-icon"><i class="fas fa-users"></i></div><div><h3><?= $stats['users'] ?></h3><p>Customers</p></div></div>
  <div class="stat-card"><div class="stat-icon"><i class="fas fa-coins"></i></div><div><h3>Rs. <?= number_format($stats['revenue']) ?></h3><p>Revenue</p></div></div>
</div>

<h2 style="margin:18px 0 12px">Orders by Status</h2>
<div class="stats-grid" style="grid-template-columns:repeat(5,1fr)">
  <?php foreach(['pending'=>'#f59e0b','processing'=>'#3b82f6','shipped'=>'#8b5cf6','delivered'=>'#10b981','cancelled'=>'#ef4444'] as $s=>$col): ?>
    <a href="orders.php?status=<?= $s ?>" class="stat-card" style="text-decoration:none;color:inherit">
      <div class="stat-icon" style="background:<?= $col ?>22;color:<?= $col ?>"><i class="fas fa-circle-notch"></i></div>
      <div><h3><?= $byStatus[$s] ?></h3><p><?= ucfirst($s) ?></p></div>
    </a>
  <?php endforeach; ?>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-top:24px">
  <div>
    <h2 style="margin-bottom:12px">Recent Orders</h2>
    <?php if (!$recent): ?><p style="color:var(--muted)">No orders yet.</p>
    <?php else: ?>
    <table class="tbl">
      <tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th><th></th></tr>
      <?php foreach($recent as $o): ?>
        <tr>
          <td>#<?= $o['id'] ?></td>
          <td><?= e($o['name']) ?></td>
          <td>Rs. <?= number_format($o['total_amount']) ?></td>
          <td><span class="badge <?= e($o['status']) ?>"><?= e(ucfirst($o['status'])) ?></span></td>
          <td><?= date('d M, h:i A', strtotime($o['created_at'])) ?></td>
          <td><a href="order_view.php?id=<?= $o['id'] ?>" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i></a></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <?php endif; ?>
  </div>
  <div>
    <h2 style="margin-bottom:12px">New Customers</h2>
    <?php if(!$recentUsers): ?><p style="color:var(--muted)">No customers yet.</p>
    <?php else: ?>
    <table class="tbl">
      <tr><th>Name</th><th>Joined</th></tr>
      <?php foreach($recentUsers as $u): ?>
        <tr>
          <td><a href="user_view.php?id=<?= $u['id'] ?>"><?= e($u['name']) ?></a><br><small style="color:var(--muted)"><?= e($u['email']) ?></small></td>
          <td><?= date('d M', strtotime($u['created_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <?php endif; ?>

    <h2 style="margin:20px 0 12px">Low Stock Alert</h2>
    <?php if(!$lowStock): ?><p style="color:var(--muted)">All products well stocked.</p>
    <?php else: ?>
    <table class="tbl">
      <tr><th>Product</th><th>Stock</th></tr>
      <?php foreach($lowStock as $p): ?>
        <tr>
          <td><a href="products.php?action=edit&id=<?= $p['id'] ?>"><?= e($p['name']) ?></a></td>
          <td><span class="badge <?= $p['stock']==0?'cancelled':'pending' ?>"><?= $p['stock'] ?> <?= e($p['unit']) ?></span></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/_layout_bottom.php'; ?>
