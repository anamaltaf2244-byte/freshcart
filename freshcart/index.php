<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Home';

$cats = $pdo->query('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id=c.id) AS item_count FROM categories c ORDER BY c.id')->fetchAll();
$featured = $pdo->query('SELECT p.*, c.slug AS cat_slug, c.name AS cat_name FROM products p JOIN categories c ON c.id=p.category_id WHERE p.is_featured=1 ORDER BY RAND() LIMIT 8')->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="container hero-grid">
    <div>
      <h1>Fresh Groceries, <span>Delivered Daily</span> to Your Door</h1>
      <p>Hand-picked fruits, farm-fresh vegetables, premium grains, and pantry essentials — all in one place. Quality you can trust at prices you'll love.</p>
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a href="<?= baseUrl('products.php') ?>" class="btn btn-primary"><i class="fas fa-shopping-basket"></i> Shop Now</a>
        <a href="<?= baseUrl('about.php') ?>" class="btn btn-outline">Learn More</a>
      </div>
    </div>
    <img src="assets/images/hero-home.jpg" alt="Fresh groceries" class="hero-img">
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cat-head">
      <div>
        <h2 class="section-title" style="margin:0">Shop by Category</h2>
        <p class="section-sub" style="margin:6px 0 0"><?= count($cats) ?> thoughtfully curated categories to cover all your daily needs.</p>
      </div>
      <a href="<?= baseUrl('products.php') ?>" class="btn btn-outline cat-viewall">View all <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="cat-grid">
      <?php foreach ($cats as $c): ?>
        <a href="<?= baseUrl('products.php?cat='.urlencode($c['slug'])) ?>" class="cat-card">
          <div class="cat-icon"><i class="fas <?= e($c['icon'] ?: 'fa-tag') ?>"></i></div>
          <h3><?= e($c['name']) ?></h3>
          <p class="cat-count"><?= (int)$c['item_count'] ?> items</p>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" style="background:#fff">
  <div class="container">
    <h2 class="section-title">Featured Products</h2>
    <p class="section-sub">Top picks from our shelves this week</p>
    <div class="prod-grid">
      <?php foreach ($featured as $p): ?>
        <div class="prod-card">
          <a href="<?= baseUrl('product.php?id='.$p['id']) ?>"><img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" class="prod-img"></a>
          <div class="prod-body">
            <span class="prod-cat"><?= e($p['cat_name']) ?></span>
            <h3 class="prod-name"><?= e($p['name']) ?></h3>
            <p class="prod-desc"><?= e(mb_substr($p['description'],0,70)) ?>…</p>
            <div class="prod-foot">
              <div class="prod-price">Rs. <?= number_format($p['price']) ?> <small>/ <?= e($p['unit']) ?></small></div>
              <button class="btn btn-primary btn-sm add-cart" data-id="<?= $p['id'] ?>"><i class="fas fa-plus"></i></button>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:30px">
      <a href="<?= baseUrl('products.php') ?>" class="btn btn-outline">View All Products <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;text-align:center">
      <?php $perks = [
        ['truck','Free Delivery','On orders above Rs. 1500'],
        ['leaf','100% Organic','Hand-picked, farm fresh'],
        ['undo','Easy Returns','7-day return policy'],
        ['headset','24/7 Support','Always here to help']
      ]; foreach ($perks as $p): ?>
        <div style="background:#fff;padding:24px;border-radius:14px;box-shadow:var(--shadow)">
          <i class="fas fa-<?= $p[0] ?>" style="font-size:36px;color:var(--green);margin-bottom:10px"></i>
          <h4><?= $p[1] ?></h4>
          <p style="color:var(--muted);font-size:14px"><?= $p[2] ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
