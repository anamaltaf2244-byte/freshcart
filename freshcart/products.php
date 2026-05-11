<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Products';

$catSlug = $_GET['cat'] ?? '';
$search  = trim($_GET['q'] ?? $_GET['search'] ?? '');
$sort    = $_GET['sort'] ?? 'newest';

$where = ['1=1']; $params = [];
if ($catSlug !== '') {
  $where[] = 'c.slug = ?'; $params[] = $catSlug;
}
if ($search !== '') {
  $where[] = '(p.name LIKE ? OR p.description LIKE ?)';
  $params[] = "%$search%"; $params[] = "%$search%";
}
$orderBy = match($sort) {
  'price_asc' => 'p.price ASC',
  'price_desc'=> 'p.price DESC',
  'name_asc'  => 'p.name ASC',
  'name_desc' => 'p.name DESC',
  default     => 'p.id DESC'
};
$sql = "SELECT p.*, c.name AS cat_name, c.slug AS cat_slug FROM products p JOIN categories c ON c.id=p.category_id WHERE ".implode(' AND ',$where)." ORDER BY $orderBy";
$stmt = $pdo->prepare($sql); $stmt->execute($params);
$products = $stmt->fetchAll();

$cats = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <h1 class="section-title" style="text-align:left;margin-bottom:6px">
      <?= $catSlug ? e(ucwords(str_replace('-',' ',$catSlug))) : 'All Products' ?>
    </h1>
    <p style="color:var(--muted);margin-bottom:20px"><?= count($products) ?> products found</p>

    <form class="toolbar" method="get">
      <input type="text" name="q" placeholder="🔍 Search products..." value="<?= e($search) ?>">
      <select name="cat" onchange="this.form.submit()">
        <option value="">All categories</option>
        <?php foreach ($cats as $c): ?>
          <option value="<?= e($c['slug']) ?>" <?= $catSlug===$c['slug']?'selected':'' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="sort-group">
        <label>Sort:</label>
        <select name="sort" onchange="this.form.submit()">
          <option value="newest"     <?= $sort==='newest'?'selected':'' ?>>Newest</option>
          <option value="price_asc"  <?= $sort==='price_asc'?'selected':'' ?>>Price: Low → High ↑</option>
          <option value="price_desc" <?= $sort==='price_desc'?'selected':'' ?>>Price: High → Low ↓</option>
          <option value="name_asc"   <?= $sort==='name_asc'?'selected':'' ?>>Name: A → Z</option>
          <option value="name_desc"  <?= $sort==='name_desc'?'selected':'' ?>>Name: Z → A</option>
        </select>
      </div>
      <button class="btn btn-primary" type="submit"><i class="fas fa-filter"></i> Apply</button>
    </form>

    <?php if (!$products): ?>
      <div class="empty"><i class="fas fa-box-open"></i><h3>No products found</h3><p>Try adjusting your search or filters.</p></div>
    <?php else: ?>
      <div class="prod-grid">
        <?php foreach ($products as $p): ?>
          <div class="prod-card">
            <a href="<?= baseUrl('product.php?id='.$p['id']) ?>"><img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" class="prod-img"></a>
            <div class="prod-body">
              <span class="prod-cat"><?= e($p['cat_name']) ?></span>
              <h3 class="prod-name"><?= e($p['name']) ?></h3>
              <p class="prod-desc"><?= e(mb_substr($p['description'] ?? '',0,70)) ?>…</p>
              <div class="prod-foot">
                <div class="prod-price">Rs. <?= number_format($p['price']) ?> <small>/ <?= e($p['unit']) ?></small></div>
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
