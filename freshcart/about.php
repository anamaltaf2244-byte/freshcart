<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle='About';
include __DIR__ . '/includes/header.php';
?>
<section class="hero" style="padding:50px 0">
  <div class="container hero-grid">
    <div>
      <h1>About <span>FreshCart</span></h1>
      <p>We believe fresh, quality groceries should be just a click away. FreshCart was born from a simple idea — connect local farms and reliable suppliers directly to your kitchen with speed, transparency, and care.</p>
    </div>
    <img src="assets/images/hero-about.jpg" alt="About us" class="hero-img">
  </div>
</section>
<section class="section">
  <div class="container" style="max-width:900px">
    <h2 class="section-title">Our Story</h2>
    <p style="text-align:center;color:var(--muted);margin-bottom:30px">From a small idea to a thriving community of happy customers — here's what drives us.</p>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;text-align:center">
      <div style="background:#fff;padding:24px;border-radius:14px;box-shadow:var(--shadow)">
        <i class="fas fa-leaf" style="font-size:36px;color:var(--green)"></i>
        <h3 style="margin:10px 0">Fresh Always</h3>
        <p style="color:var(--muted)">Daily-stocked produce hand-picked for quality.</p>
      </div>
      <div style="background:#fff;padding:24px;border-radius:14px;box-shadow:var(--shadow)">
        <i class="fas fa-truck-fast" style="font-size:36px;color:var(--green)"></i>
        <h3 style="margin:10px 0">Fast Delivery</h3>
        <p style="color:var(--muted)">Same-day delivery in most areas, every day.</p>
      </div>
      <div style="background:#fff;padding:24px;border-radius:14px;box-shadow:var(--shadow)">
        <i class="fas fa-tag" style="font-size:36px;color:var(--green)"></i>
        <h3 style="margin:10px 0">Best Prices</h3>
        <p style="color:var(--muted)">Direct sourcing means lower prices for you.</p>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
