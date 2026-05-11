<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$pageTitle = 'My Orders';
$orders = $pdo->prepare('SELECT * FROM orders WHERE user_id=? ORDER BY id DESC');
$orders->execute([$_SESSION['user_id']]);
$orders = $orders->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <h1 class="section-title" style="text-align:left">My Orders</h1>
    <?php if ($m=flash('success')): ?><div class="alert alert-success"><?= e($m) ?></div><?php endif; ?>
    <?php if (!$orders): ?>
      <div class="empty"><i class="fas fa-box"></i><h3>No orders yet</h3><a href="<?= baseUrl('products.php') ?>" class="btn btn-primary" style="margin-top:14px">Start Shopping</a></div>
    <?php else: ?>
      <?php foreach ($orders as $o):
        $itemsStmt = $pdo->prepare('SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE oi.order_id=?');
        $itemsStmt->execute([$o['id']]); $oitems = $itemsStmt->fetchAll();
      ?>
      <div style="background:#fff;border-radius:14px;box-shadow:var(--shadow);padding:20px;margin-bottom:18px">
        <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:12px">
          <div>
            <strong>Order #<?= $o['id'] ?></strong>
            <span class="badge <?= e($o['status']) ?>" style="margin-left:8px"><?= e(ucfirst($o['status'])) ?></span>
            <p style="color:var(--muted);font-size:13px;margin-top:4px"><?= date('d M Y, h:i A', strtotime($o['created_at'])) ?></p>
          </div>
          <div style="text-align:right">
            <div style="font-weight:700;color:var(--green);font-size:20px">Rs. <?= number_format($o['total_amount']) ?></div>
            <p style="color:var(--muted);font-size:13px"><?= e($o['payment_method']) ?></p>
          </div>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:12px;border-top:1px solid var(--border);padding-top:12px">
          <?php foreach ($oitems as $it): ?>
            <div style="display:flex;align-items:center;gap:8px;background:var(--soft);padding:6px 10px;border-radius:8px">
              <img src="<?= e($it['image']) ?>" style="width:40px;height:40px;object-fit:cover;border-radius:6px" alt="">
              <span style="font-size:13px"><?= e($it['name']) ?> × <?= $it['quantity'] ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
