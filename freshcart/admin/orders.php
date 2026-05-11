<?php
$pageTitle='Orders';
require __DIR__ . '/_layout_top.php';
if (isset($_POST['order_id'],$_POST['status'])) {
  $pdo->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$_POST['status'],(int)$_POST['order_id']]);
  flash('msg','Order status updated.');
  header('Location: orders.php'); exit;
}
$msg=flash('msg');
$orders = $pdo->query('SELECT o.*, u.name, u.email FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC')->fetchAll();
?>
<div class="admin-head"><h1>Orders</h1></div>
<?php if($msg):?><div class="alert alert-success"><?= e($msg) ?></div><?php endif;?>
<?php if(!$orders):?><p>No orders yet.</p><?php else:?>
<table class="tbl">
  <tr><th>#</th><th>Customer</th><th>Total</th><th>Items</th><th>Status</th><th>Date</th><th>Update</th></tr>
  <?php foreach($orders as $o):
    $items=$pdo->prepare('SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE oi.order_id=?');
    $items->execute([$o['id']]); $items=$items->fetchAll();
  ?>
  <tr>
    <td>#<?= $o['id'] ?></td>
    <td><?= e($o['name']) ?><br><small style="color:var(--muted)"><?= e($o['email']) ?></small></td>
    <td>Rs. <?= number_format($o['total_amount']) ?></td>
    <td><?php foreach($items as $it): echo e($it['name']).' × '.$it['quantity'].'<br>'; endforeach; ?></td>
    <td><span class="badge <?= e($o['status']) ?>"><?= e(ucfirst($o['status'])) ?></span></td>
    <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
    <td>
      <form method="post" style="display:flex;gap:6px">
        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
        <select name="status">
          <?php foreach(['pending','processing','shipped','delivered','cancelled'] as $s):?>
            <option <?= $o['status']===$s?'selected':'' ?>><?= $s ?></option>
          <?php endforeach;?>
        </select>
        <button class="btn btn-primary btn-sm">Save</button>
      </form>
    </td>
  </tr>
  <?php endforeach;?>
</table>
<?php endif;?>
<?php require __DIR__ . '/_layout_bottom.php'; ?>
