<?php
require_once __DIR__ . '/includes/functions.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT p.*, c.name AS cat_name, c.slug AS cat_slug FROM products p JOIN categories c ON c.id=p.category_id WHERE p.id=?');
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) { http_response_code(404); echo 'Not found'; exit; }
$pageTitle = $p['name'];

$rel = $pdo->prepare('SELECT * FROM products WHERE category_id=? AND id<>? ORDER BY RAND() LIMIT 4');
$rel->execute([$p['category_id'],$p['id']]);
$related = $rel->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;background:#fff;padding:30px;border-radius:14px;box-shadow:var(--shadow)">
      <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" style="border-radius:14px;width:100%">
      <div>
        <span class="prod-cat"><?= e($p['cat_name']) ?></span>
        <h1 style="margin:8px 0"><?= e($p['name']) ?></h1>
        <div class="prod-price" style="font-size:30px;margin:12px 0">Rs. <?= number_format($p['price']) ?> <small>/ <?= e($p['unit']) ?></small></div>
        <p style="color:var(--muted);margin-bottom:20px"><?= e($p['description']) ?></p>
        <p><strong>In Stock:</strong> <?= (int)$p['stock'] ?> <?= e($p['unit']) ?></p>
        <button class="btn btn-primary add-cart" data-id="<?= $p['id'] ?>" style="margin-top:20px"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
        <a href="<?= baseUrl('cart.php') ?>" class="btn btn-outline" style="margin-top:20px">Go to Cart</a>
      </div>
    </div>

    <?php if ($related): ?>
      <h2 style="margin:40px 0 20px">Related Products</h2>
      <div class="prod-grid">
        <?php foreach ($related as $r): ?>
          <div class="prod-card">
            <a href="<?= baseUrl('product.php?id='.$r['id']) ?>"><img src="<?= e($r['image']) ?>" alt="<?= e($r['name']) ?>" class="prod-img"></a>
            <div class="prod-body">
              <h3 class="prod-name"><?= e($r['name']) ?></h3>
              <div class="prod-foot">
                <div class="prod-price">Rs. <?= number_format($r['price']) ?></div>
                <button class="btn btn-primary btn-sm add-cart" data-id="<?= $r['id'] ?>"><i class="fas fa-plus"></i></button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
