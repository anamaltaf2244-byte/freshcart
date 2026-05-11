<?php
$pageTitle='Users';
require __DIR__ . '/_layout_top.php';
if (isset($_GET['delete'])) {
  $id=(int)$_GET['delete'];
  if ($id !== (int)$_SESSION['user_id']) {
    $pdo->prepare('DELETE FROM users WHERE id=?')->execute([$id]);
    flash('msg','User deleted.');
  } else flash('msg','You cannot delete your own account.');
  header('Location: users.php'); exit;
}
$msg=flash('msg');
$users = $pdo->query('SELECT u.*, (SELECT COUNT(*) FROM orders WHERE user_id=u.id) AS oc FROM users u ORDER BY u.id DESC')->fetchAll();
?>
<div class="admin-head"><h1>Users</h1></div>
<?php if($msg):?><div class="alert alert-success"><?= e($msg) ?></div><?php endif;?>
<table class="tbl">
  <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Orders</th><th>Joined</th><th>Action</th></tr>
  <?php foreach($users as $u):?>
  <tr>
    <td>#<?= $u['id'] ?></td><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td>
    <td><?= e($u['phone'] ?? '—') ?></td>
    <td><span class="badge <?= $u['role']==='admin'?'processing':'delivered' ?>"><?= e($u['role']) ?></span></td>
    <td><?= $u['oc'] ?></td>
    <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
    <td>
      <?php if ((int)$u['id']!==(int)$_SESSION['user_id']):?>
        <a href="?delete=<?= $u['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this user?')"><i class="fas fa-trash"></i></a>
      <?php else: ?>—<?php endif;?>
    </td>
  </tr>
  <?php endforeach;?>
</table>
<?php require __DIR__ . '/_layout_bottom.php'; ?>
