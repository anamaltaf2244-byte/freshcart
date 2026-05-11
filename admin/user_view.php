<?php
$pageTitle='Customer Details';
require __DIR__ . '/_layout_top.php';
$id=(int)($_GET['id']??0);
$st=$pdo->prepare('SELECT * FROM users WHERE id=?'); $st->execute([$id]); $u=$st->fetch();
if (!$u) { echo '<p>User not found.</p>'; require __DIR__.'/_layout_bottom.php'; exit; }

$ord=$pdo->prepare('SELECT * FROM orders WHERE user_id=? ORDER BY id DESC');
$ord->execute([$id]); $orders=$ord->fetchAll();

$totalSpent=0; $statusCnt=['pending'=>0,'processing'=>0,'shipped'=>0,'delivered'=>0,'cancelled'=>0];
foreach($orders as $o){ if($o['status']!=='cancelled') $totalSpent+=$o['total_amount']; $statusCnt[$o['status']]=($statusCnt[$o['status']]??0)+1; }
?>
<div class="admin-head">
  <h1><i class="fas fa-user-circle"></i> <?= e($u['name']) ?></h1>
  <a href="users.php" class="btn btn-outline">← Back to users</a>
</div>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:20px">
  <div class="auth-card" style="max-width:none;margin:0">
    <h3 style="margin-bottom:10px">Profile</h3>
    <p><strong>Email:</strong> <?= e($u['email']) ?></p>
    <p><strong>Phone:</strong> <?= e($u['phone'] ?: '—') ?></p>
    <p><strong>Address:</strong><br><?= nl2br(e($u['address'] ?: '—')) ?></p>
    <p><strong>Location:</strong> <?= e($u['location'] ?: '—') ?></p>
    <p><strong>Role:</strong> <span class="badge <?= $u['role']==='admin'?'processing':'delivered' ?>"><?= e($u['role']) ?></span></p>
    <p><strong>Joined:</strong> <?= date('d M Y', strtotime($u['created_at'])) ?></p>
  </div>
  <div>
    <div class="stats-grid" style="grid-template-columns:repeat(3,1fr)">
      <div class="stat-card"><div class="stat-icon"><i class="fas fa-shopping-bag"></i></div><div><h3><?= count($orders) ?></h3><p>Total Orders</p></div></div>
      <div class="stat-card"><div class="stat-icon"><i class="fas fa-coins"></i></div><div><h3>Rs. <?= number_format($totalSpent) ?></h3><p>Total Spent</p></div></div>
      <div class="stat-card"><div class="stat-icon"><i class="fas fa-check-circle"></i></div><div><h3><?= $statusCnt['delivered'] ?></h3><p>Delivered</p></div></div>
    </div>
    <h2 style="margin:18px 0 12px">Order History</h2>
    <?php if(!$orders):?><p style="color:var(--muted)">No orders placed yet.</p>
    <?php else:?>
    <table class="tbl">
      <tr><th>#</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th></th></tr>
      <?php foreach($orders as $o):?>
      <tr>
        <td>#<?= $o['id'] ?></td>
        <td>Rs. <?= number_format($o['total_amount']) ?></td>
        <td><?= e($o['payment_method']) ?></td>
        <td><span class="badge <?= e($o['status']) ?>"><?= ucfirst($o['status']) ?></span></td>
        <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
        <td><a href="order_view.php?id=<?= $o['id'] ?>" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i></a></td>
      </tr>
      <?php endforeach;?>
    </table>
    <?php endif;?>
  </div>
</div>
<?php require __DIR__ . '/_layout_bottom.php'; ?>
