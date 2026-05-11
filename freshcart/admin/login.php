<?php
require_once __DIR__ . '/../includes/functions.php';
$err=null;
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
  $st=$pdo->prepare('SELECT * FROM users WHERE email=? AND role="admin"');
  $st->execute([$email]); $u=$st->fetch();
  if ($u && password_verify($pass,$u['password'])) {
    $_SESSION['user_id']=$u['id']; $_SESSION['user_name']=$u['name']; $_SESSION['role']='admin';
    header('Location: index.php'); exit;
  } else $err='Invalid admin credentials.';
}
?>
<!DOCTYPE html><html><head><title>Admin Login | FreshCart</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="<?= baseUrl('assets/css/style.css') ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head><body style="background:#0f172a">
<div class="auth-wrap">
  <div class="auth-card">
    <h2><i class="fas fa-user-shield"></i> Admin Login</h2>
    <p class="sub">Restricted area. Authorized staff only.</p>
    <?php if($err):?><div class="alert alert-error"><?= e($err) ?></div><?php endif;?>
    <form method="post">
      <div class="form-group"><label>Email</label><input type="email" name="email" required value="admin@freshcart.com"></div>
      <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
      <button class="btn btn-primary btn-block">Login</button>
    </form>
    <p class="form-foot"><a href="<?= baseUrl('index.php') ?>">← Back to store</a></p>
  </div>
</div></body></html>
