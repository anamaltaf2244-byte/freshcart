<?php
$pageTitle='Orders';
require __DIR__ . '/_layout_top.php';

if (isset($_POST['order_id'],$_POST['status'])) {
  $pdo->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$_POST['status'],(int)$_POST['order_id']]);
  flash('msg','Order status updated.');
  $back='orders.php'.(!empty($_POST['return_status'])?'?status='.urlencode($_POST['return_status']):'');
  header('Location: '.$back); exit;
}
$msg=flash('msg');

$statuses = ['all','pending','processing','shipped','delivered','cancelled'];
$filter = $_GET['status'] ?? 'all';
if (!in_array($filter,$statuses)) $filter='all';

$counts=['all'=>(int)$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn()];
foreach ($pdo->query('SELECT status,COUNT(*) c FROM orders GROUP BY status') as $r) $counts[$r['status']]=(int)$r['c'];

if ($filter==='all') {
  $orders = $pdo->query('SELECT o.*, u.name, u.email FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC')->fetchAll();
} else {
  $st=$pdo->prepare('SELECT o.*, u.name, u.email FROM orders o JOIN users u ON u.id=o.user_id WHERE o.status=? ORDER BY o.id DESC');
  $st->execute([$filter]); $orders=$st->fetchAll();
}
?>
<div class="admin-head"><h1>Orders</h1></div>
<?php if($msg):?><div class="alert alert-success"><?= e($msg) ?></div><?php endif;?>

<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px">
  <?php foreach($statuses as $s): $active=$filter===$s; ?>
    <a href="?status=<?= $s ?>" class="btn <?= $active?'btn-primary':'btn-outline' ?> btn-sm">
      <?= ucfirst($s) ?> <span style="opacity:.8">(<?= $counts[$s] ?? 0 ?>)</span>
    </a>
  <?php endforeach; ?>
</div>

<?php if(!$orders):?><p>No orders in this view.</p><?php else:?>
<table class="tbl">
  <tr><th>#</th><th>Customer</th><th>Total</th><th>Items</th><th>Payment</th><th>Status</th><th>Date</th><th>Actions</th></tr>
  <?php foreach($orders as $o):
    $items=$pdo->prepare('SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE oi.order_id=?');
    $items->execute([$o['id']]); $items=$items->fetchAll();
  ?>
  <tr>
    <td>#<?= $o['id'] ?></td>
    <td><?= e($o['name']) ?><br><small style="color:var(--muted)"><?= e($o['email']) ?></small></td>
    <td>Rs. <?= number_format($o['total_amount']) ?></td>
    <td><?php foreach($items as $it): echo e($it['name']).' × '.$it['quantity'].'<br>'; endforeach; ?></td>
    <td><?= e($o['payment_method']) ?></td>
    <td><span class="badge <?= e($o['status']) ?>"><?= e(ucfirst($o['status'])) ?></span></td>
    <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
    <td>
      <form method="post" style="display:flex;gap:6px;align-items:center;margin-bottom:6px">
        <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
        <input type="hidden" name="return_status" value="<?= e($filter) ?>">
        <select name="status">
          <?php foreach(['pending','processing','shipped','delivered','cancelled'] as $s):?>
            <option <?= $o['status']===$s?'selected':'' ?>><?= $s ?></option>
          <?php endforeach;?>
        </select>
        <button class="btn btn-primary btn-sm">Save</button>
      </form>
      <a href="order_view.php?id=<?= $o['id'] ?>" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i> View</a>
    </td>
  </tr>
  <?php endforeach;?>
</table>
<?php endif;?>
<?php require __DIR__ . '/_layout_bottom.php'; ?>
