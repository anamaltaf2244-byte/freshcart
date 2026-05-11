<?php
$pageTitle='Order Details';
require __DIR__ . '/_layout_top.php';
$id=(int)($_GET['id']??0);
$st=$pdo->prepare('SELECT o.*, u.name AS uname, u.email AS uemail, u.phone AS uphone, u.location AS ulocation FROM orders o JOIN users u ON u.id=o.user_id WHERE o.id=?');
$st->execute([$id]); $o=$st->fetch();
if (!$o) { echo '<p>Order not found.</p>'; require __DIR__.'/_layout_bottom.php'; exit; }

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['status'])) {
  $pdo->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$_POST['status'],$id]);
  flash('msg','Status updated.');
  header('Location: order_view.php?id='.$id); exit;
}
$msg=flash('msg');

$items=$pdo->prepare('SELECT oi.*, p.name, p.image, p.unit FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE oi.order_id=?');
$items->execute([$id]); $items=$items->fetchAll();
?>
<div class="admin-head">
  <h1>Order #<?= $o['id'] ?></h1>
  <a href="orders.php" class="btn btn-outline">← Back to orders</a>
</div>
<?php if($msg):?><div class="alert alert-success"><?= e($msg) ?></div><?php endif;?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px">
  <div class="auth-card" style="max-width:none;margin:0">
    <h3 style="margin-bottom:10px"><i class="fas fa-user"></i> Customer</h3>
    <p><strong><?= e($o['uname']) ?></strong></p>
    <p style="color:var(--muted)"><i class="fas fa-envelope"></i> <?= e($o['uemail']) ?></p>
    <p style="color:var(--muted)"><i class="fas fa-phone"></i> <?= e($o['phone']) ?></p>
    <?php if($o['ulocation']):?><p style="color:var(--muted)"><i class="fas fa-map-marker-alt"></i> <?= e($o['ulocation']) ?></p><?php endif;?>
    <p style="margin-top:10px"><a href="user_view.php?id=<?= $o['user_id'] ?>" class="btn btn-outline btn-sm">View customer profile</a></p>
  </div>
  <div class="auth-card" style="max-width:none;margin:0">
    <h3 style="margin-bottom:10px"><i class="fas fa-truck"></i> Shipping & Payment</h3>
    <p><strong>Address:</strong><br><?= nl2br(e($o['address'])) ?></p>
    <p style="margin-top:8px"><strong>Payment:</strong> <?= e($o['payment_method']) ?></p>
    <p><strong>Placed:</strong> <?= date('d M Y, h:i A', strtotime($o['created_at'])) ?></p>
    <p style="margin-top:10px"><strong>Status:</strong> <span class="badge <?= e($o['status']) ?>"><?= ucfirst($o['status']) ?></span></p>
    <form method="post" style="display:flex;gap:8px;margin-top:10px">
      <select name="status">
        <?php foreach(['pending','processing','shipped','delivered','cancelled'] as $s):?>
          <option <?= $o['status']===$s?'selected':'' ?>><?= $s ?></option>
        <?php endforeach;?>
      </select>
      <button class="btn btn-primary btn-sm">Update Status</button>
    </form>
  </div>
</div>

<h2 style="margin-bottom:12px">Items</h2>
<table class="tbl">
  <tr><th>Img</th><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr>
  <?php $sum=0; foreach($items as $it): $sub=$it['price']*$it['quantity']; $sum+=$sub; ?>
    <tr>
      <td><img src="<?= e(baseUrl($it['image'])) ?>" alt="" style="width:50px;height:50px;object-fit:cover;border-radius:6px"></td>
      <td><?= e($it['name']) ?></td>
      <td>Rs. <?= number_format($it['price']) ?> / <?= e($it['unit']) ?></td>
      <td><?= $it['quantity'] ?></td>
      <td>Rs. <?= number_format($sub) ?></td>
    </tr>
  <?php endforeach; ?>
  <tr><td colspan="4" style="text-align:right"><strong>Total</strong></td><td><strong>Rs. <?= number_format($o['total_amount']) ?></strong></td></tr>
</table>
<?php require __DIR__ . '/_layout_bottom.php'; ?>
