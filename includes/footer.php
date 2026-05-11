</main>
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="logo" style="color:var(--green);margin-bottom:12px"><i class="fas fa-leaf"></i> FreshCart</div>
        <p>Your trusted online grocery store delivering farm-fresh produce, daily essentials and bakery treats right to your doorstep.</p>
        <div class="social">
          <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
          <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
      </div>
      <div>
        <h4>Shop</h4>
        <ul>
          <li><a href="<?= baseUrl('products.php') ?>">All Products</a></li>
          <li><a href="<?= baseUrl('products.php?cat=fruits') ?>">Fruits</a></li>
          <li><a href="<?= baseUrl('products.php?cat=vegetables') ?>">Vegetables</a></li>
          <li><a href="<?= baseUrl('products.php?cat=bread-bakery') ?>">Bakery</a></li>
        </ul>
      </div>
      <div>
        <h4>Company</h4>
        <ul>
          <li><a href="<?= baseUrl('about.php') ?>">About Us</a></li>
          <li><a href="<?= baseUrl('contact.php') ?>">Contact</a></li>
          <li><a href="<?= baseUrl('login.php') ?>">My Account</a></li>
          <li><a href="<?= baseUrl('orders.php') ?>">Order History</a></li>
          <li><a href="<?= baseUrl('feedback.php') ?>">Feedback</a></li>
        </ul>
      </div>
      <div>
        <h4>Contact</h4>
        <ul>
          <li><i class="fas fa-map-marker-alt"></i> 123 Green Street, City</li>
          <li><i class="fas fa-phone"></i> +92 300 1234567</li>
          <li><i class="fas fa-envelope"></i> hello@freshcart.com</li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">© <?= date('Y') ?> FreshCart. All rights reserved. Made with <i class="fas fa-heart" style="color:#ef4444"></i> for fresh living.</div>
  </div>
</footer>

<a href="https://wa.me/923001234567?text=Hi%20FreshCart%2C%20I%20need%20help" target="_blank" class="float-btn whatsapp-btn" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
<a href="<?= baseUrl('feedback.php') ?>" class="float-btn feedback-btn" aria-label="Give Feedback" title="Share your feedback" style="background:#f59e0b"><i class="fas fa-comment-dots"></i></a>
<button class="float-btn scroll-btn" aria-label="Scroll to top"><i class="fas fa-arrow-up"></i></button>
<button class="float-btn read-btn" aria-label="Read page aloud" title="Read page aloud"><i class="fas fa-volume-up"></i></button>


<!-- Chatbot Widget -->
<button class="chat-btn" id="chatToggle" aria-label="Open chat"><i class="fas fa-comments"></i></button>
<div class="chatbot" id="chatbot" role="dialog" aria-label="FreshCart Assistant">
  <div class="chat-header">
    <i class="fas fa-robot" style="font-size:20px"></i>
    <div><h4>FreshCart Assistant</h4><small>Online · Replies instantly</small></div>
    <button class="chat-close" id="chatClose" aria-label="Close">&times;</button>
  </div>
  <div class="chat-body" id="chatBody">
    <div class="chat-msg bot">👋 Hi! I'm your FreshCart helper. Ask me anything about products, delivery, or your order.</div>
  </div>
  <div class="chat-quick">
    <button data-q="What categories do you have?">Categories</button>
    <button data-q="How does delivery work?">Delivery</button>
    <button data-q="What is the return policy?">Returns</button>
    <button data-q="How do I track my order?">Track order</button>
  </div>
  <form class="chat-input" id="chatForm" autocomplete="off">
    <input type="text" id="chatInput" placeholder="Type your message..." maxlength="200">
    <button type="submit" aria-label="Send"><i class="fas fa-paper-plane"></i></button>
  </form>
</div>

<script src="<?= baseUrl('assets/js/main.js') ?>"></script>
</body>
</html>
