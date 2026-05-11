<?php
$pageTitle='Products';
require __DIR__ . '/_layout_top.php';
$action = $_GET['action'] ?? 'list';
$msg = flash('msg');

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $id=(int)($_POST['id']??0);
  // Handle image: prefer uploaded file, else use the URL/path field
  $image = trim($_POST['image'] ?? '');
  if (!empty($_FILES['image_file']['name']) && $_FILES['image_file']['error']===UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp','gif'];
    if (in_array($ext, $allowed)) {
      $uploadDir = __DIR__ . '/../assets/images/products/';
      if (!is_dir($uploadDir)) mkdir($uploadDir, 0775, true);
      $fname = 'p_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
      if (move_uploaded_file($_FILES['image_file']['tmp_name'], $uploadDir . $fname)) {
        $image = 'assets/images/products/' . $fname;
      }
    }
  }
  $data=[trim($_POST['name']),trim($_POST['description']),(float)$_POST['price'],trim($_POST['unit']),(int)$_POST['stock'],$image,(int)$_POST['category_id'],isset($_POST['is_featured'])?1:0];
  if ($id) {
    $pdo->prepare('UPDATE products SET name=?,description=?,price=?,unit=?,stock=?,image=?,category_id=?,is_featured=? WHERE id=?')
        ->execute(array_merge($data,[$id]));
    flash('msg','Product updated.');
  } else {
    $pdo->prepare('INSERT INTO products (name,description,price,unit,stock,image,category_id,is_featured) VALUES (?,?,?,?,?,?,?,?)')->execute($data);
    flash('msg','Product added.');
  }
  header('Location: products.php'); exit;
}
if ($action==='delete' && isset($_GET['id'])) {
  $pdo->prepare('DELETE FROM products WHERE id=?')->execute([(int)$_GET['id']]);
  flash('msg','Product deleted.');
  header('Location: products.php'); exit;
}

$cats = $pdo->query('SELECT * FROM categories')->fetchAll();
$editing = null;
if ($action==='edit' && isset($_GET['id'])) {
  $st=$pdo->prepare('SELECT * FROM products WHERE id=?'); $st->execute([(int)$_GET['id']]); $editing=$st->fetch();
}
$products = $pdo->query('SELECT p.*, c.name AS cat_name FROM products p JOIN categories c ON c.id=p.category_id ORDER BY p.id DESC')->fetchAll();
?>
<div class="admin-head">
  <h1>Manage Products</h1>
  <?php if ($action==='list'): ?>
    <a href="?action=add" class="btn btn-primary"><i class="fas fa-plus"></i> Add Product</a>
  <?php else: ?>
    <a href="products.php" class="btn btn-outline">← Back to list</a>
  <?php endif; ?>
</div>
<?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>

<?php if ($action==='add' || $action==='edit'): ?>
  <form method="post" enctype="multipart/form-data" class="auth-card" style="max-width:none;margin:0">
    <input type="hidden" name="id" value="<?= $editing['id'] ?? '' ?>">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
      <div class="form-group"><label>Name</label><input name="name" required value="<?= e($editing['name']??'') ?>"></div>
      <div class="form-group"><label>Category</label><select name="category_id" required>
        <?php foreach($cats as $c):?><option value="<?= $c['id'] ?>" <?= ($editing['category_id']??0)==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach;?>
      </select></div>
      <div class="form-group"><label>Price (Rs.)</label><input type="number" step="0.01" name="price" required value="<?= e($editing['price']??'') ?>"></div>
      <div class="form-group"><label>Unit</label><input name="unit" required value="<?= e($editing['unit']??'kg') ?>"></div>
      <div class="form-group"><label>Stock</label><input type="number" name="stock" required value="<?= e($editing['stock']??100) ?>"></div>
      <div class="form-group"><label>Image URL or path</label><input name="image" value="<?= e($editing['image']??'') ?>" placeholder="assets/images/products/example.jpg"></div>
      <div class="form-group"><label>Or upload image</label><input type="file" name="image_file" accept="image/*"></div>
    </div>
    <div class="form-group"><label>Description</label><textarea name="description" rows="3"><?= e($editing['description']??'') ?></textarea></div>
    <div class="form-group"><label><input type="checkbox" name="is_featured" <?= ($editing['is_featured']??0)?'checked':'' ?>> Featured product</label></div>
    <button class="btn btn-primary"><?= $editing?'Update':'Add' ?> Product</button>
  </form>
<?php else: ?>
  <table class="tbl">
    <tr><th>Img</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Featured</th><th>Actions</th></tr>
    <?php foreach($products as $p):?>
    <tr>
      <td><img src="<?= e($p['image']) ?>" alt=""></td>
      <td><?= e($p['name']) ?></td><td><?= e($p['cat_name']) ?></td>
      <td>Rs. <?= number_format($p['price']) ?> / <?= e($p['unit']) ?></td>
      <td><?= $p['stock'] ?></td>
      <td><?= $p['is_featured']?'<i class="fas fa-star" style="color:#f59e0b"></i>':'—' ?></td>
      <td>
        <a href="?action=edit&id=<?= $p['id'] ?>" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
        <a href="?action=delete&id=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?')"><i class="fas fa-trash"></i></a>
      </td>
    </tr>
    <?php endforeach;?>
  </table>
<?php endif; ?>
<?php require __DIR__ . '/_layout_bottom.php'; ?>
