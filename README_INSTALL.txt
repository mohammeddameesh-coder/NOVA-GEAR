NOVA GEAR — MODERN EDITION v2.0
================================

Upgraded modern edition of the NOVA GEAR academic gaming store.
Pure PHP + MySQL/MariaDB + HTML + CSS + Vanilla JS (zero frameworks, zero Composer, zero external runtime dependencies).

WHAT'S NEW IN v2.0
- Expanded from 5 categories / 30 products to 6 balanced categories / 40 products.
- Added brand-new category: تجهيزات الست أب والبث (Gaming Mouse, RGB XL Mousepad, 27" 2K 170Hz Monitor, RGB Streaming Mic, Elgato Stream Deck).
- Added new products in Headsets, PC Parts (NZXT Kraken 240 RGB Liquid Cooler), and PlayStation (PS5 Gold Collector Bundle & DualSense Cobalt Blue).
- Replaced ALL remote image URLs & low-res thumbnails with high-resolution local studio photography + custom dark-studio hardware SVGs (100% offline-ready!).
- Redesigned UI with sticky glassmorphism header, Cairo + Space Grotesk typography, hero product showcase, smart dark/light studio product framing, badges & discount percentages, live search, sort & deals filter, specs chips, related products, live order total calculator, and interactive slide-over Shopping Cart + multi-item COD Checkout (cart.php).

PROJECT FILES
- index.php       Flagship homepage (hero, trust strip, 6 categories with counts, featured picks, hot deals)
- shop.php        Full catalog with live search, category pills, deals filter, and sorting
- product.php     Product showcase, specs chips, add-to-cart, quick COD order form, related items
- cart.php        Interactive shopping cart & multi-item Cash-on-Delivery checkout
- contact.php     Store info cards + contact form
- db.php          Database connection + safe escaping & smart media helpers
- config.php      Database settings (host, username, password, port)
- functions.php   Reusable modern product card component
- header.php      Sticky glassmorphism header with search & cart badge
- footer.php      Multi-column footer + slide-over cart drawer + toast host
- style.css       Modern responsive cyber-studio CSS design system
- app.js          Zero-dependency vanilla JS for cart drawer, toasts, live totals, mobile menu
- database.sql    Single clean SQL file (drops & recreates novagear DB with 6 categories & 40 products)
- images/         100% local studio photos, hero artwork, and fallback SVGs

INSTALL (WAMP / XAMPP)
1. Start WAMP and ensure MariaDB/MySQL service is running.
2. Back up any previous novagear folder/database if needed.
3. Copy the `novagear` folder to your web root (e.g. `D:\WAMP64\www\novagear`).
4. Open phpMyAdmin -> Import -> select `novagear/database.sql` -> Go.
5. Check `config.php`:
   - Keep `DB_PORT` as `3307` if WAMP uses MariaDB on 3307.
   - Change `DB_PORT` to `3306` if your MySQL/MariaDB runs on 3306.
6. Visit: http://localhost/novagear/
