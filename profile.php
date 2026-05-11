<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$pageTitle = 'Profile';
$err=null; $ok=null;
$u = $pdo->prepare('SELECT * FROM users WHERE id=?'); $u->execute([$_SESSION['user_id']]); $u=$u->fetch();

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name = trim($_POST['name'] ?? ''); $phone=trim($_POST['phone'] ?? '');
  $address=trim($_POST['address'] ?? ''); $location=trim($_POST['location'] ?? ''); $newPass=$_POST['new_password'] ?? '';
  if (!$name) $err='Name is required.';
  else {
    if ($newPass) {
      if (strlen($newPass)<6) { $err='Password must be 6+ chars.'; }
      else {
        $h = password_hash($newPass, PASSWORD_BCRYPT);
        $pdo->prepare('UPDATE users SET name=?,phone=?,address=?,location=?,password=? WHERE id=?')
            ->execute([$name,$phone,$address,$location,$h,$_SESSION['user_id']]);
      }
    } else {
      $pdo->prepare('UPDATE users SET name=?,phone=?,address=?,location=? WHERE id=?')
          ->execute([$name,$phone,$address,$location,$_SESSION['user_id']]);
    }
    if (!$err) { $ok='Profile updated!'; $_SESSION['user_name']=$name;
      $u = $pdo->prepare('SELECT * FROM users WHERE id=?'); $u->execute([$_SESSION['user_id']]); $u=$u->fetch();
    }
  }
}
include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <h1 class="section-title" style="text-align:left">My Profile</h1>
    <div style="display:grid;grid-template-columns:1fr 2fr;gap:24px">
      <div style="background:#fff;border-radius:14px;box-shadow:var(--shadow);padding:24px;text-align:center;height:fit-content">
        <div style="width:90px;height:90px;background:var(--green-light);color:var(--green);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:38px"><i class="fas fa-user"></i></div>
        <h3><?= e($u['name']) ?></h3>
        <p style="color:var(--muted);font-size:14px"><?= e($u['email']) ?></p>
        <a href="<?= baseUrl('orders.php') ?>" class="btn btn-outline btn-block" style="margin-top:14px"><i class="fas fa-box"></i> My Orders</a>
        <a href="<?= baseUrl('logout.php') ?>" class="btn btn-danger btn-block" style="margin-top:8px"><i class="fas fa-sign-out-alt"></i> Logout</a>
      </div>
      <div class="auth-card" style="max-width:none;margin:0">
        <h3 style="margin-bottom:18px">Edit Profile</h3>
        <?php if ($err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>
        <?php if ($ok): ?><div class="alert alert-success"><?= e($ok) ?></div><?php endif; ?>
        <form method="post">
          <div class="form-group"><label>Name</label><input name="name" value="<?= e($u['name']) ?>" required></div>
          <div class="form-group"><label>Email</label><input type="email" value="<?= e($u['email']) ?>" disabled></div>
          <div class="form-group"><label>Phone</label><input name="phone" value="<?= e($u['phone'] ?? '') ?>"></div>
          <div class="form-group"><label>Address</label><textarea name="address" rows="3"><?= e($u['address'] ?? '') ?></textarea></div>
          <div class="form-group"><label><i class="fas fa-map-marker-alt" style="color:var(--green)"></i> Location (City / Area)</label><input name="location" value="<?= e($u['location'] ?? '') ?>" placeholder="e.g. Karachi, Gulshan-e-Iqbal" maxlength="150"></div>
          <div class="form-group"><label>New Password (leave blank to keep current)</label><input type="password" name="new_password" minlength="6"></div>
          <button class="btn btn-primary">Save Changes</button>
        </form>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
