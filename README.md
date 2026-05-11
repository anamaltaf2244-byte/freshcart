# 🛒 FreshCart - Digital Grocery Store

A complete responsive grocery store website built with **HTML, CSS, JavaScript, PHP & MySQL**.

## 📋 Features

### 🛍️ Customer Side
- User Sign Up / Login (session-based, password hashed with `password_hash`)
- Browse products by 8 categories (Fruits, Vegetables, Wheat & Grains, Rice, Bread & Bakery, Pulses, Cold Drinks, Juices)
- Search & filter products, sort by price (low→high / high→low) and name
- Add to cart (dynamic JS updates), update quantity, remove items
- Checkout & place orders
- Order history & profile management
- "Recommended for you" smart suggestions based on cart

### 🛠️ Admin Side
- Separate admin login (`/admin/login.php`)
- Add / Edit / Delete products
- Manage categories
- View all orders & order details
- Manage users

### 🎨 UI/UX
- Modern grocery theme — fresh green (#16a34a) + white + soft tones
- Fully responsive (mobile / tablet / desktop)
- Sticky navbar with hamburger toggle
- Smooth animations & hover transitions
- Font Awesome icons
- WhatsApp floating button
- Scroll-to-top button
- 🔊 **Read Aloud accessibility button** (uses Web Speech API for blind users)
- Real product images from Unsplash CDN

### 🔐 Security
- Password hashing (bcrypt via `password_hash`)
- Session-based authentication
- Prepared SQL statements (PDO) — SQL injection safe
- Form validation on client & server
- Admin role check on every admin page

---

## 🚀 Setup Instructions

### 1. Requirements
- XAMPP / WAMP / MAMP (PHP 7.4+ and MySQL 5.7+)
- A modern browser

### 2. Install
1. Copy the entire `freshcart` folder into your `htdocs` directory (XAMPP) or `www` (WAMP).
2. Start **Apache** and **MySQL** from your control panel.

### 3. Database
1. Open `http://localhost/phpmyadmin`
2. Create a new database called **`freshcart_db`** (or import directly).
3. Click **Import** → choose `database/freshcart_db.sql` → Go.
   - This creates all tables AND inserts sample categories, ~30 products, and a default admin.

### 4. Configure
Open `config/db.php` and adjust if needed (defaults work with XAMPP):
```php
$host = 'localhost';
$db   = 'freshcart_db';
$user = 'root';
$pass = '';
```

### 5. Run
Visit: **`http://localhost/freshcart/`**

### 🔑 Default Logins
| Role  | Email                | Password   |
|-------|----------------------|------------|
| Admin | admin@freshcart.com  | admin123   |
| User  | (sign up your own)   | —          |

Admin panel: **`http://localhost/freshcart/admin/`**

---

## 📁 Project Structure
```
freshcart/
├── index.php              # Home page
├── products.php           # Products & categories with sort/filter
├── product.php            # Single product detail
├── cart.php               # Cart page
├── checkout.php           # Checkout
├── login.php              # User login
├── signup.php             # User signup
├── logout.php
├── profile.php            # User dashboard / profile
├── orders.php             # Order history
├── contact.php
├── about.php
├── config/db.php          # DB connection (PDO)
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── functions.php
├── api/
│   ├── add_to_cart.php
│   ├── update_cart.php
│   └── remove_from_cart.php
├── admin/
│   ├── index.php          # Admin dashboard
│   ├── login.php
│   ├── products.php       # CRUD products
│   ├── categories.php
│   ├── orders.php
│   └── users.php
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── images/            # placeholder folder (real images via Unsplash)
└── database/
    └── freshcart_db.sql
```

---

## ♿ Accessibility — Read Aloud
Click the **🔊 speaker button** (bottom-left) on any page. The browser's built-in speech synthesis will read all main content aloud. Click again to stop. Works in Chrome, Edge, Safari, and Firefox.

## 📱 WhatsApp Contact
Click the green WhatsApp button (bottom-right). Edit the number in `includes/footer.php` (`WHATSAPP_NUMBER`).

---

Enjoy! 🥬🍎🥖
