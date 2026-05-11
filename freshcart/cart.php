<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$pageTitle = 'Cart';
$items = cartItems($pdo);
$total = cartTotal($items);

// Smart recommendations: based on categories already in cart, fall back to random featured
$rec = [];
if ($items) {
  $catIds = array_unique(array_column($items, 'category_id'));
  $prodIds = array_column($items, 'id');
  $in = implode(',', array_fill(0, count($catIds), '?'));
  $notIn = implode(',', array_fill(0, count($prodIds), '?'));
  $sql = "SELECT * FROM products WHERE category_id IN ($in) AND id NOT IN ($notIn) ORDER BY RAND() LIMIT 4";
  $st = $pdo->prepare($sql); $st->execute(array_merge($catIds,$prodIds));
  $rec = $st->fetchAll();
}
if (!$rec) $rec = $pdo->query('SELECT * FROM products WHERE is_featured=1 ORDER BY RAND() LIMIT 4')->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <h1 class="section-title" style="text-align:left">Your Cart</h1>
    <?php if (!$items): ?>
      <div class="empty"><i class="fas fa-shopping-cart"></i><h3>Your cart is empty</h3><p>Add fresh products to get started!</p>
        <a href="<?= baseUrl('products.php') ?>" class="btn btn-primary" style="margin-top:14px">Continue Shopping</a>
      </div>
    <?php else: ?>
      <div class="cart-wrap">
        <div class="cart-list">
          <?php foreach ($items as $i): ?>
            <div class="cart-row" data-id="<?= $i['cart_id'] ?>">
              <img src="<?= e($i['image']) ?>" alt="<?= e($i['name']) ?>">
              <div class="cart-info">
                <h4><?= e($i['name']) ?></h4>
                <p style="color:var(--muted);font-size:13px">Rs. <?= number_format($i['price']) ?> / <?= e($i['unit']) ?></p>
                <div class="qty" style="margin-top:8px">
                  <button data-action="dec">−</button><span><?= $i['quantity'] ?></span><button data-action="inc">+</button>
                </div>
              </div>
              <div style="text-align:right">
                <div style="font-weight:700;color:var(--green);font-size:18px">Rs. <?= number_format($i['price']*$i['quantity']) ?></div>
                <button class="btn btn-danger btn-sm cart-remove" data-id="<?= $i['cart_id'] ?>" style="margin-top:8px"><i class="fas fa-trash"></i></button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="summary">
          <h3>Order Summary</h3>
          <div class="summary-row"><span>Subtotal</span><span>Rs. <?= number_format($total) ?></span></div>
          <div class="summary-row"><span>Shipping</span><span><?= $total>=1500?'<span style="color:var(--green)">FREE</span>':'Rs. 100' ?></span></div>
          <div class="summary-row total"><span>Total</span><span>Rs. <?= number_format($total + ($total>=1500?0:100)) ?></span></div>
          <a href="<?= baseUrl('checkout.php') ?>" class="btn btn-primary btn-block" style="margin-top:14px"><i class="fas fa-credit-card"></i> Checkout</a>
          <a href="<?= baseUrl('products.php') ?>" class="btn btn-outline btn-block" style="margin-top:8px">Continue Shopping</a>
        </div>
      </div>

      <h2 style="margin:40px 0 20px">Recommended for You</h2>
      <div class="prod-grid">
        <?php foreach ($rec as $p): ?>
          <div class="prod-card">
            <a href="<?= baseUrl('product.php?id='.$p['id']) ?>"><img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" class="prod-img"></a>
            <div class="prod-body">
              <h3 class="prod-name"><?= e($p['name']) ?></h3>
              <div class="prod-foot">
                <div class="prod-price">Rs. <?= number_format($p['price']) ?></div>
                <button class="btn btn-primary btn-sm add-cart" data-id="<?= $p['id'] ?>"><i class="fas fa-plus"></i></button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
