<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle='Login or Sign Up';
$err=null; $ok=null;
$mode = $_GET['mode'] ?? 'login'; // login | signup
if (!in_array($mode,['login','signup'])) $mode='login';

// reCAPTCHA (Google v2 test keys — replace in production)
$RECAPTCHA_SITE_KEY   = '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI';
$RECAPTCHA_SECRET_KEY = '6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe';

function verifyRecaptcha($secret,$response){
  if(!$response) return false;
  $ch=curl_init('https://www.google.com/recaptcha/api/siteverify');
  curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,
    CURLOPT_POSTFIELDS=>http_build_query(['secret'=>$secret,'response'=>$response])]);
  $r=curl_exec($ch); curl_close($ch);
  $j=json_decode($r,true); return !empty($j['success']);
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $action = $_POST['action'] ?? 'login';
  $captcha = $_POST['g-recaptcha-response'] ?? '';

  if (!verifyRecaptcha($RECAPTCHA_SECRET_KEY,$captcha)) {
    $err='Please complete the reCAPTCHA.';
    $mode = $action;
  } elseif ($action==='signup') {
    $mode='signup';
    $name=trim($_POST['name']??''); $email=trim($_POST['email']??'');
    $pass=$_POST['password']??''; $cpass=$_POST['confirm']??'';
    if (strlen($name)<2 || strlen($name)>20) $err='Name must be 2–20 characters.';
    elseif (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>38) $err='Email must be valid and ≤38 characters.';
    elseif (strlen($pass)<6) $err='Password must be at least 6 characters.';
    elseif ($pass!==$cpass) $err='Passwords do not match.';
    else {
      $st=$pdo->prepare('SELECT id FROM users WHERE email=?'); $st->execute([$email]);
      if ($st->fetch()) $err='Email already registered.';
      else {
        $hash=password_hash($pass,PASSWORD_DEFAULT);
        $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,"user")')
            ->execute([$name,$email,$hash]);
        $uid=$pdo->lastInsertId();
        $_SESSION['user_id']=$uid; $_SESSION['user_name']=$name; $_SESSION['user_role']='user';
        header('Location: '.baseUrl('profile.php')); exit;
      }
    }
  } else { // login
    $mode='login';
    $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
    if (strlen($email)>38) $err='Email must be ≤38 characters.';
    else {
      $st=$pdo->prepare('SELECT * FROM users WHERE email=?'); $st->execute([$email]);
      $u=$st->fetch();
      if (!$u || !password_verify($pass,$u['password'])) $err='Invalid email or password.';
      else {
        $_SESSION['user_id']=$u['id']; $_SESSION['user_name']=$u['name']; $_SESSION['user_role']=$u['role'];
        header('Location: '.($u['role']==='admin'?baseUrl('admin/index.php'):baseUrl('profile.php'))); exit;
      }
    }
  }
}
include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container" style="max-width:520px">
    <div class="auth-card">
      <div class="auth-tabs" style="display:flex;border-bottom:2px solid #eee;margin-bottom:24px">
        <button type="button" class="auth-tab <?= $mode==='login'?'active':'' ?>" data-mode="login"
          style="flex:1;padding:12px;border:none;background:none;font-weight:600;cursor:pointer;border-bottom:3px solid <?= $mode==='login'?'var(--green)':'transparent' ?>;color:<?= $mode==='login'?'var(--green)':'#666' ?>">
          <i class="fas fa-sign-in-alt"></i> Login
        </button>
        <button type="button" class="auth-tab <?= $mode==='signup'?'active':'' ?>" data-mode="signup"
          style="flex:1;padding:12px;border:none;background:none;font-weight:600;cursor:pointer;border-bottom:3px solid <?= $mode==='signup'?'var(--green)':'transparent' ?>;color:<?= $mode==='signup'?'var(--green)':'#666' ?>">
          <i class="fas fa-user-plus"></i> Sign Up
        </button>
      </div>

      <?php if ($err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>

      <!-- Google Sign-In (placeholder - configure GOOGLE_CLIENT_ID in includes/functions.php) -->
      <a href="<?= baseUrl('api/google_login.php') ?>" class="btn" style="width:100%;background:#fff;border:1px solid #ddd;color:#333;display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:16px">
        <img src="https://www.google.com/favicon.ico" width="18" height="18" alt=""> Continue with Google
      </a>
      <div style="text-align:center;color:#999;margin:14px 0;position:relative">
        <span style="background:#fff;padding:0 12px;position:relative;z-index:1">or</span>
        <hr style="position:absolute;top:50%;left:0;right:0;border:none;border-top:1px solid #eee;z-index:0">
      </div>

      <!-- LOGIN FORM -->
      <form method="post" id="loginForm" style="display:<?= $mode==='login'?'block':'none' ?>">
        <input type="hidden" name="action" value="login">
        <div class="form-group"><label>Email</label>
          <input type="email" name="email" maxlength="38" required placeholder="you@example.com"></div>
        <div class="form-group"><label>Password</label>
          <input type="password" name="password" required></div>
        <div class="g-recaptcha" data-sitekey="<?= $RECAPTCHA_SITE_KEY ?>" style="margin:14px 0"></div>
        <button class="btn btn-primary" style="width:100%"><i class="fas fa-sign-in-alt"></i> Login</button>
        <p style="text-align:center;margin-top:14px;color:#666">
          Don't have an account?
          <a href="#" class="switch-mode" data-mode="signup" style="color:var(--green);font-weight:600">Create one</a>
        </p>
      </form>

      <!-- SIGNUP FORM -->
      <form method="post" id="signupForm" style="display:<?= $mode==='signup'?'block':'none' ?>">
        <input type="hidden" name="action" value="signup">
        <div class="form-group"><label>Name (max 20)</label>
          <input name="name" maxlength="20" required placeholder="Your name"></div>
        <div class="form-group"><label>Email (max 38)</label>
          <input type="email" name="email" maxlength="38" required placeholder="you@x.com"></div>
        <div class="form-group"><label>Password</label>
          <input type="password" name="password" minlength="6" required></div>
        <div class="form-group"><label>Confirm Password</label>
          <input type="password" name="confirm" minlength="6" required></div>
        <div class="g-recaptcha" data-sitekey="<?= $RECAPTCHA_SITE_KEY ?>" style="margin:14px 0"></div>
        <button class="btn btn-primary" style="width:100%"><i class="fas fa-user-plus"></i> Create Account</button>
        <p style="text-align:center;margin-top:14px;color:#666">
          Already have an account?
          <a href="#" class="switch-mode" data-mode="login" style="color:var(--green);font-weight:600">Login</a>
        </p>
      </form>
    </div>
  </div>
</section>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
document.querySelectorAll('.auth-tab, .switch-mode').forEach(el=>{
  el.addEventListener('click',e=>{
    e.preventDefault();
    const m = el.dataset.mode;
    document.getElementById('loginForm').style.display  = m==='login'?'block':'none';
    document.getElementById('signupForm').style.display = m==='signup'?'block':'none';
    document.querySelectorAll('.auth-tab').forEach(t=>{
      const active = t.dataset.mode===m;
      t.style.borderBottomColor = active?'var(--green)':'transparent';
      t.style.color = active?'var(--green)':'#666';
    });
  });
});
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
