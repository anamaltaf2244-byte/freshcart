<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$pageTitle = 'Checkout';
$items = cartItems($pdo);
if (!$items) { header('Location: cart.php'); exit; }

$err=null; $success=null;
$user = $pdo->prepare('SELECT * FROM users WHERE id=?');
$user->execute([$_SESSION['user_id']]); $user=$user->fetch();

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $address = trim($_POST['address'] ?? '');
  $phone   = trim($_POST['phone'] ?? '');
  $payment = $_POST['payment'] ?? 'Cash on Delivery';
  if (!$address || !$phone) $err='Address and phone are required.';
  else {
    $sub = cartTotal($items);
    $ship = $sub>=1500?0:100;
    $total = $sub+$ship;
    $pdo->beginTransaction();
    try {
      $o = $pdo->prepare('INSERT INTO orders (user_id,total_amount,address,phone,payment_method) VALUES (?,?,?,?,?)');
      $o->execute([$_SESSION['user_id'],$total,$address,$phone,$payment]);
      $oid = $pdo->lastInsertId();
      $oi = $pdo->prepare('INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)');
      foreach ($items as $i) $oi->execute([$oid,$i['id'],$i['quantity'],$i['price']]);
      $pdo->prepare('DELETE FROM cart WHERE user_id=?')->execute([$_SESSION['user_id']]);
      $pdo->commit();
      flash('success','Order #'.$oid.' placed successfully! 🎉');
      header('Location: orders.php'); exit;
    } catch (Exception $e) { $pdo->rollBack(); $err='Order failed. Please try again.'; }
  }
}
$sub = cartTotal($items); $ship = $sub>=1500?0:100; $total = $sub+$ship;
include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <h1 class="section-title" style="text-align:left">Checkout</h1>
    <?php if ($err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>
    <div class="cart-wrap">
      <form method="post" class="auth-card" style="max-width:none;margin:0">
        <h3 style="margin-bottom:18px">Delivery Information</h3>
        <div class="form-group"><label>Full Name</label><input type="text" value="<?= e($user['name']) ?>" disabled></div>
        <div class="form-group"><label>Email</label><input type="email" value="<?= e($user['email']) ?>" disabled></div>
        <div class="form-group"><label>Phone *</label><input type="text" name="phone" required value="<?= e($user['phone'] ?? '') ?>"></div>
        <div class="form-group"><label>Delivery Address *</label><textarea name="address" rows="3" required><?= e($user['address'] ?? '') ?></textarea></div>
        <div class="form-group"><label>Payment Method</label>
          <select name="payment">
            <option>Cash on Delivery</option>
            <option>Bank Transfer</option>
            <option>Easypaisa / JazzCash</option>
          </select>
        </div>
        <button class="btn btn-primary btn-block" type="submit"><i class="fas fa-check"></i> Place Order</button>
      </form>
      <div class="summary">
        <h3>Order Summary</h3>
        <?php foreach ($items as $i): ?>
          <div class="summary-row"><span><?= e($i['name']) ?> × <?= $i['quantity'] ?></span><span>Rs. <?= number_format($i['price']*$i['quantity']) ?></span></div>
        <?php endforeach; ?>
        <div class="summary-row" style="border-top:1px dashed var(--border);margin-top:8px;padding-top:8px"><span>Subtotal</span><span>Rs. <?= number_format($sub) ?></span></div>
        <div class="summary-row"><span>Shipping</span><span><?= $ship?'Rs. '.$ship:'<span style="color:var(--green)">FREE</span>' ?></span></div>
        <div class="summary-row total"><span>Total</span><span>Rs. <?= number_format($total) ?></span></div>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
