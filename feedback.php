<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Feedback';
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $rating  = (int)($_POST['rating'] ?? 0);
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '' || $rating < 1 || $rating > 5) {
        $error = 'Please fill all fields and select a rating.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO feedbacks (name,email,rating,message) VALUES (?,?,?,?)');
        $stmt->execute([$name, $email, $rating, $message]);
        $success = 'Thank you for your feedback! 💚';
    }
}

include __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <h2 class="section-title" style="text-align:center">Share Your Feedback</h2>
    <p class="section-sub" style="text-align:center">We'd love to hear about your FreshCart experience.</p>

    <form method="post" class="feedback-form">
      <?php if ($success): ?><div style="background:#dcfce7;color:#166534;padding:12px;border-radius:8px;margin-bottom:16px"><?= e($success) ?></div><?php endif; ?>
      <?php if ($error): ?><div style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:8px;margin-bottom:16px"><?= e($error) ?></div><?php endif; ?>

      <div style="margin-bottom:14px">
        <label style="display:block;margin-bottom:6px;font-weight:600">Name</label>
        <input type="text" name="name" maxlength="100" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px">
      </div>
      <div style="margin-bottom:14px">
        <label style="display:block;margin-bottom:6px;font-weight:600">Email</label>
        <input type="email" name="email" maxlength="150" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px">
      </div>
      <div style="margin-bottom:14px">
        <label style="display:block;margin-bottom:6px;font-weight:600">Rating</label>
        <div class="star-rating">
          <?php for ($i = 5; $i >= 1; $i--): ?>
            <input type="radio" name="rating" id="star<?= $i ?>" value="<?= $i ?>" <?= $i===5?'checked':'' ?>>
            <label for="star<?= $i ?>" title="<?= $i ?> stars">★</label>
          <?php endfor; ?>
        </div>
      </div>
      <div style="margin-bottom:18px">
        <label style="display:block;margin-bottom:6px;font-weight:600">Your Feedback</label>
        <textarea name="message" rows="5" required style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;resize:vertical"></textarea>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%"><i class="fas fa-paper-plane"></i> Submit Feedback</button>
    </form>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
