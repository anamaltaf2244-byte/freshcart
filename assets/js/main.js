// ===== FreshCart Frontend JS =====
document.addEventListener('DOMContentLoaded', () => {

  // Mobile menu toggle
  const toggle = document.querySelector('.menu-toggle');
  const links = document.querySelector('.nav-links');
  if (toggle && links) {
    toggle.addEventListener('click', () => links.classList.toggle('open'));
  }

  // Scroll-to-top
  const scrollBtn = document.querySelector('.scroll-btn');
  if (scrollBtn) {
    window.addEventListener('scroll', () => {
      scrollBtn.classList.toggle('show', window.scrollY > 400);
    });
    scrollBtn.addEventListener('click', () => window.scrollTo({top:0,behavior:'smooth'}));
  }

  // Add to cart
  document.querySelectorAll('.add-cart').forEach(btn => {
    btn.addEventListener('click', async (e) => {
      e.preventDefault();
      const id = btn.dataset.id;
      const qty = btn.dataset.qty || 1;
      try {
        const res = await fetch(BASE_URL + 'api/add_to_cart.php', {
          method:'POST',
          headers:{'Content-Type':'application/x-www-form-urlencoded'},
          body:`product_id=${id}&quantity=${qty}`
        });
        const data = await res.json();
        if (data.success) {
          updateCartCount(data.count);
          showToast('Added to cart!', 'success');
        } else if (data.redirect) {
          window.location.href = data.redirect;
        } else {
          showToast(data.message || 'Error', 'error');
        }
      } catch (err) { showToast('Network error', 'error'); }
    });
  });

  // Cart qty +/-
  document.querySelectorAll('.qty button').forEach(b => {
    b.addEventListener('click', async () => {
      const row = b.closest('.cart-row');
      const id = row.dataset.id;
      const action = b.dataset.action;
      const span = row.querySelector('.qty span');
      let q = parseInt(span.textContent);
      q = action === 'inc' ? q+1 : Math.max(1, q-1);
      const res = await fetch(BASE_URL + 'api/update_cart.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:`cart_id=${id}&quantity=${q}`
      });
      if ((await res.json()).success) location.reload();
    });
  });

  // Remove cart item
  document.querySelectorAll('.cart-remove').forEach(b => {
    b.addEventListener('click', async () => {
      if (!confirm('Remove this item from cart?')) return;
      const id = b.dataset.id;
      const res = await fetch(BASE_URL + 'api/remove_from_cart.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:`cart_id=${id}`
      });
      if ((await res.json()).success) location.reload();
    });
  });

  // ===== Read Aloud (accessibility for visually-impaired users) =====
  const readBtn = document.querySelector('.read-btn');
  if (readBtn && 'speechSynthesis' in window) {
    let speaking = false;
    readBtn.addEventListener('click', () => {
      if (speaking) {
        speechSynthesis.cancel(); speaking = false;
        readBtn.classList.remove('active');
        readBtn.innerHTML = '<i class="fas fa-volume-up"></i>';
        return;
      }
      const main = document.querySelector('main') || document.body;
      // Strip nav, footer, and floating buttons from spoken text
      const clone = main.cloneNode(true);
      clone.querySelectorAll('.navbar,.footer,.float-btn,script,style').forEach(n => n.remove());
      const text = clone.innerText.replace(/\s+/g, ' ').trim();
      if (!text) return;
      const u = new SpeechSynthesisUtterance(text);
      u.rate = 1; u.pitch = 1; u.lang = 'en-US';
      u.onend = () => { speaking = false; readBtn.classList.remove('active'); readBtn.innerHTML='<i class="fas fa-volume-up"></i>'; };
      speechSynthesis.speak(u);
      speaking = true;
      readBtn.classList.add('active');
      readBtn.innerHTML = '<i class="fas fa-stop"></i>';
    });
  } else if (readBtn) {
    readBtn.style.display = 'none';
  }
});

function updateCartCount(n) {
  const el = document.querySelector('.cart-count');
  if (el) el.textContent = n;
}

function showToast(msg, type='success') {
  const t = document.createElement('div');
  t.textContent = msg;
  t.style.cssText = `position:fixed;top:90px;right:20px;background:${type==='error'?'#dc2626':'#16a34a'};color:#fff;padding:12px 20px;border-radius:10px;box-shadow:0 8px 20px rgba(0,0,0,.15);z-index:9999;font-weight:500;animation:slideIn .3s`;
  document.body.appendChild(t);
  setTimeout(() => { t.style.opacity='0'; t.style.transition='.3s'; setTimeout(()=>t.remove(),300); }, 2200);
}

/* ===== FreshCart Chatbot ===== */
(function(){
  const toggle = document.getElementById('chatToggle');
  const bot    = document.getElementById('chatbot');
  const close  = document.getElementById('chatClose');
  const body   = document.getElementById('chatBody');
  const form   = document.getElementById('chatForm');
  const input  = document.getElementById('chatInput');
  if(!toggle || !bot) return;

  const KB = [
    {k:['hello','hi','hey','salam','assalam'], a:"Hello! 👋 Welcome to FreshCart. How can I help you today?"},
    {k:['categor','section','depart'], a:"We have 9 categories: Fruits, Vegetables, Wheat & Grains, Rice, Bread & Bakery, Pulses, Cold Drinks, Juices, and Home Accessories."},
    {k:['delivery','ship','deliver'], a:"🚚 Free delivery on orders above Rs. 1500. Standard delivery takes 1–2 days within the city."},
    {k:['return','refund','exchange'], a:"We offer a 7-day easy return policy on all unopened items. Just contact support."},
    {k:['payment','pay','cod','card'], a:"We accept Cash on Delivery (COD), debit/credit cards, and bank transfers."},
    {k:['track','order status','where is my'], a:"You can track your order from the 'My Orders' page after logging in."},
    {k:['account','sign up','register','login'], a:"Click the 'Login' button at the top right to sign up or log in. We also support Google sign-in."},
    {k:['contact','support','help','phone','email'], a:"📞 +92 300 1234567   📧 hello@freshcart.com   You can also use our Contact page or WhatsApp us."},
    {k:['discount','offer','sale','promo','coupon'], a:"Check the homepage for current featured deals — fresh discounts every week!"},
    {k:['organic','fresh','quality'], a:"All our produce is hand-picked, farm-fresh, and 100% organic where labeled."},
    {k:['price','cost','rate'], a:"Prices are listed on each product page in PKR. Bulk discounts available — just ask!"},
    {k:['feedback','review','rating'], a:"We'd love your feedback! Visit the Feedback page from the menu to share your thoughts."},
    {k:['thank','thanks','shukria'], a:"You're welcome! 💚 Happy shopping with FreshCart."},
    {k:['bye','goodbye','see you'], a:"Goodbye! Come back soon for fresh groceries 🛒"}
  ];

  function reply(text){
    const t = text.toLowerCase();
    for(const item of KB){
      if(item.k.some(k => t.includes(k))) return item.a;
    }
    return "I'm not sure about that 🤔. Try asking about categories, delivery, returns, payment, or your order. You can also visit our Contact page.";
  }

  function addMsg(text, who){
    const div = document.createElement('div');
    div.className = 'chat-msg ' + who;
    div.textContent = text;
    body.appendChild(div);
    body.scrollTop = body.scrollHeight;
  }

  function send(text){
    if(!text.trim()) return;
    addMsg(text, 'user');
    setTimeout(() => addMsg(reply(text), 'bot'), 450);
  }

  toggle.addEventListener('click', () => bot.classList.toggle('open'));
  close.addEventListener('click', () => bot.classList.remove('open'));
  form.addEventListener('submit', e => {
    e.preventDefault();
    const v = input.value;
    input.value = '';
    send(v);
  });
  document.querySelectorAll('.chat-quick button').forEach(b => {
    b.addEventListener('click', () => send(b.dataset.q));
  });
})();
