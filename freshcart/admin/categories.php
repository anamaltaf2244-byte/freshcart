<?php
$pageTitle='Categories';
require __DIR__ . '/_layout_top.php';
$msg=flash('msg');
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $id=(int)($_POST['id']??0);
  $name=trim($_POST['name']); $img=trim($_POST['image']);
  $slug=strtolower(preg_replace('/[^a-z0-9]+/i','-',$name));
  if ($id) {
    $pdo->prepare('UPDATE categories SET name=?,slug=?,image=? WHERE id=?')->execute([$name,$slug,$img,$id]);
    flash('msg','Category updated.');
  } else {
    $pdo->prepare('INSERT INTO categories (name,slug,image) VALUES (?,?,?)')->execute([$name,$slug,$img]);
    flash('msg','Category added.');
  }
  header('Location: categories.php'); exit;
}
if (isset($_GET['delete'])) {
  $pdo->prepare('DELETE FROM categories WHERE id=?')->execute([(int)$_GET['delete']]);
  flash('msg','Category deleted.'); header('Location: categories.php'); exit;
}
$cats = $pdo->query('SELECT c.*, (SELECT COUNT(*) FROM products WHERE category_id=c.id) AS pc FROM categories c ORDER BY c.id')->fetchAll();
?>
<div class="admin-head"><h1>Categories</h1></div>
<?php if($msg):?><div class="alert alert-success"><?= e($msg) ?></div><?php endif;?>
<div style="display:grid;grid-template-columns:1fr 2fr;gap:24px">
  <form method="post" class="auth-card" style="max-width:none;margin:0">
    <h3 style="margin-bottom:14px">Add / Edit Category</h3>
    <input type="hidden" name="id" id="cid">
    <div class="form-group"><label>Name</label><input name="name" id="cname" required></div>
    <div class="form-group"><label>Image URL</label><input name="image" id="cimg" required></div>
    <button class="btn btn-primary">Save</button>
    <button type="button" onclick="document.getElementById('cid').value='';document.getElementById('cname').value='';document.getElementById('cimg').value=''" class="btn btn-outline">Clear</button>
  </form>
  <table class="tbl">
    <tr><th>Img</th><th>Name</th><th>Slug</th><th>Products</th><th>Actions</th></tr>
    <?php foreach($cats as $c):?>
    <tr>
      <td><img src="<?= e($c['image']) ?>" alt=""></td>
      <td><?= e($c['name']) ?></td><td><?= e($c['slug']) ?></td><td><?= $c['pc'] ?></td>
      <td>
        <button class="btn btn-outline btn-sm" onclick="document.getElementById('cid').value='<?= $c['id'] ?>';document.getElementById('cname').value=<?= json_encode($c['name']) ?>;document.getElementById('cimg').value=<?= json_encode($c['image']) ?>;window.scrollTo({top:0,behavior:'smooth'})"><i class="fas fa-edit"></i></button>
        <a href="?delete=<?= $c['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete category and its products?')"><i class="fas fa-trash"></i></a>
      </td>
    </tr>
    <?php endforeach;?>
  </table>
</div>
<?php require __DIR__ . '/_layout_bottom.php'; ?>
