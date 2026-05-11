<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle='Contact';
$ok=null; $err=null;
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $n=trim($_POST['name']??''); $e=trim($_POST['email']??''); $s=trim($_POST['subject']??''); $m=trim($_POST['message']??'');
  if (!$n||!$e||!$m) $err='Please fill required fields.';
  elseif (strlen($n)>20) $err='Name must be ≤20 characters.';
  elseif (!filter_var($e,FILTER_VALIDATE_EMAIL)||strlen($e)>20) $err='Valid email ≤20 characters required.';
  else {
    $pdo->prepare('INSERT INTO contact_messages (name,email,subject,message) VALUES (?,?,?,?)')->execute([$n,$e,$s,$m]);
    $ok='Thanks! We\'ll get back to you soon.';
  }
}
include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <h1 class="section-title">Get in Touch</h1>
    <p class="section-sub">Have a question? We'd love to hear from you.</p>
    <div style="display:grid;grid-template-columns:1fr 2fr;gap:24px" class="contact-grid">
      <div style="background:#fff;border-radius:14px;box-shadow:var(--shadow);padding:24px">
        <h3 style="margin-bottom:14px;color:var(--green)">Reach Us</h3>
        <p style="margin:10px 0"><i class="fas fa-map-marker-alt" style="color:var(--green);width:20px"></i> 123 Green Street, City</p>
        <p style="margin:10px 0"><i class="fas fa-phone" style="color:var(--green);width:20px"></i> +92 300 1234567</p>
        <p style="margin:10px 0"><i class="fas fa-envelope" style="color:var(--green);width:20px"></i> hello@freshcart.com</p>
        <p style="margin:10px 0"><i class="fas fa-clock" style="color:var(--green);width:20px"></i> Mon–Sun: 8am – 10pm</p>
      </div>
      <div class="auth-card" style="max-width:none;margin:0">
        <?php if ($ok): ?><div class="alert alert-success"><?= e($ok) ?></div><?php endif; ?>
        <?php if ($err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endif; ?>
        <form method="post">
          <div class="form-group"><label>Name * (max 20)</label><input name="name" maxlength="20" required></div>
          <div class="form-group"><label>Email * (max 38)</label><input type="email" name="email" maxlength="38" required></div>
          <div class="form-group"><label>Subject</label><input name="subject" maxlength="100"></div>
          <div class="form-group"><label>Message *</label><textarea name="message" rows="5" required></textarea></div>
          <button class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send Message</button>
        </form>
      </div>
    </div>

    <!-- MAP SECTION -->
    <h2 style="margin-top:40px;color:var(--green)"><i class="fas fa-map-marked-alt"></i> Find Us</h2>
    <div style="margin-top:16px;border-radius:14px;overflow:hidden;box-shadow:var(--shadow)">
      <iframe
        src="https://www.openstreetmap.org/export/embed.html?bbox=74.3000%2C31.5000%2C74.4200%2C31.5800&amp;layer=mapnik&amp;marker=31.5400%2C74.3600"
        style="width:100%;height:400px;border:0" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade" title="FreshCart Location"></iframe>
      <p style="padding:10px;background:#f8f9fa;margin:0;text-align:center;font-size:14px">
        <a href="https://www.openstreetmap.org/?mlat=31.5400&mlon=74.3600#map=13/31.5400/74.3600" target="_blank" style="color:var(--green)">
          <i class="fas fa-external-link-alt"></i> View Larger Map
        </a>
      </p>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
