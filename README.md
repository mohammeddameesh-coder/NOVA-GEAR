# NOVA GEAR v2.0 — Gaming Hardware E-Commerce Store

A clean, academic-grade Arabic RTL gaming hardware e-commerce web application built with **Pure PHP**, **MySQLi (InnoDB)**, **HTML5**, **CSS3**, and **Vanilla JavaScript** — with zero external frameworks or Composer dependencies.

## Features

- **Dark Cyber-Studio RTL Design**: Responsive Arabic (`dir="rtl"`) UI with sticky glassmorphism header, smart studio media framing, live search, category/deals filters, and sorting.
- **3NF Normalized Relational Database (`database.sql`)**:
  - `categories` & `products` (6 categories, 40 local-asset products)
  - `orders` (order header) + `order_items` (line items with `ON DELETE CASCADE` on `order_id` and `ON DELETE RESTRICT` on `product_id`)
  - `messages` (customer contact inquiries)
  - Performance indexes: `idx_products_category`, `idx_products_price`, `idx_products_featured`, `idx_orders_created`
- **ACID Transactions & Safe Stock Management (`cart.php`, `product.php`)**:
  - Multi-item checkout and single-item quick orders run inside `mysqli_begin_transaction` / `commit` / `rollback` with prepared statements.
  - Atomic stock check and deduction (`UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?`) prevents overselling and rolls back with a clear Arabic error message if stock is insufficient.
- **Explicit Data Structures (`app.js`)**:
  - **Stack (LIFO) — `UndoStack`**: Stores removed cart items from the Cart Drawer or `cart.php` and enables instant one-click **"تراجع"** (Undo) from the toast notification.
  - **Singly Linked List — `RecentlyViewedLinkedList` & `ListNode`**: Tracks the 5 most recently viewed products (with deduplication at the head and `localStorage` persistence under `novagear_recent_v2`) and renders a compact **"شاهدت مؤخرًا"** strip on `index.php` and `product.php`.

## Folder Structure

```text
novagear/
├── index.php          # Homepage (hero, categories, featured picks, deals, recently viewed)
├── shop.php           # Full catalog with search, category pills, deals filter, and sorting
├── product.php        # Product details, quick transactional COD order, recently viewed tracker
├── cart.php           # Multi-item shopping cart & transactional COD checkout with receipt
├── contact.php        # Store info and contact form
├── header.php         # Shared RTL header, search bar, and cart badge
├── footer.php         # Shared footer, slide-over cart drawer, and toast host
├── functions.php      # Reusable product card component
├── db.php             # MySQLi connection and escaping/media helpers
├── config.php         # Database credentials and port configuration
├── database.sql       # Complete 3NF schema, indexes, and seed data
├── app.js             # Cart logic, UndoStack (LIFO), RecentlyViewedLinkedList, UI interactions
├── style.css          # Dark cyber-studio RTL design system
├── images/            # 100% local product photos and SVG fallbacks
└── README.md          # Project documentation
```

## Setup (WAMP / XAMPP)

1. **Start Services**: Launch WAMP or XAMPP and make sure **Apache** and **MariaDB / MySQL** are running.
2. **Copy Project Files**: Place the `novagear` folder inside your web server root:
   - **WAMP**: `C:\wamp64\www\novagear` (or `D:\WAMP64\www\novagear`)
   - **XAMPP**: `C:\xampp\htdocs\novagear`
3. **Import Database**:
   - Open `http://localhost/phpmyadmin`
   - Click **Import**, choose `novagear/database.sql`, and click **Go** (this creates the `novagear` database, 3NF tables, indexes, and sample catalog).
4. **Verify Database Port (`config.php`)**:
   - Default `DB_PORT` is `3307` (standard WAMP MariaDB port).
   - If your MySQL/MariaDB server runs on `3306` (common in XAMPP), update `DB_PORT` in `config.php` to `3306`.
5. **Run the Store**:
   - Open your browser and visit `http://localhost/novagear/`
