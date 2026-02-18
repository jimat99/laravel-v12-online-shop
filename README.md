# 🛒 Laravel E-Commerce System

A production-ready E-Commerce web application built with **Laravel 12**.  
Designed with clean architecture, transactional stock protection, and scalable structure.

---

## 🚀 Features

### 🔐 Authentication
- Laravel Breeze authentication
- Login / Register
- Auth-protected cart & checkout
- User-specific order history
- Secure route protection

---

### 🧑‍💼 Admin Panel
- Admin dashboard layout
- Category CRUD
- Product CRUD
- Order management
- Update order status (pending, paid, shipped, completed)
- Role-based protection

---

### 🛍 Shop System
- Public product listing
- Product detail page
- Category filtering
- Clean shop UI
- Stock display

---

### 🛒 Database Cart System (Auth-Only)
- Persistent cart stored in database
- One cart per user
- Prevent duplicate cart items
- Quantity update & removal
- Multi-device safe
- Cart cleared after checkout
- Ownership validation (users cannot modify others' carts)

---

### 🧾 Checkout System
- Shipping information validation
- Safe total recalculation from database
- Order + OrderItem creation
- Automatic stock deduction
- Cart clearing after successful checkout
- Success page protection

---

### 🛡 Advanced Stock Protection
- `DB::transaction()` for atomic operations
- `lockForUpdate()` row-level locking
- Prevent negative stock
- Prevent race condition during simultaneous checkout
- Rollback protection on failure

---

### 📦 Order Management
- Orders linked to users
- Order items snapshot pricing
- Secure user order history
- Pagination
- Order detail page

---

### ✉ Email Invoice System
- Mailable-based architecture
- Dynamic Blade email template
- Order details included
- Shipping information included
- Configurable mail driver
- Queue-ready structure

---

## 🧠 Architecture Highlights

- Relational database design
- Eloquent relationships
- Transaction-based checkout
- Row locking for concurrency control
- Separation between admin & user systems
- Scalable route structure
- Production-ready code organization

---

## 🗂 Database Structure Overview

### Users
- id
- name
- email
- password

### Categories
- id
- name
- slug

### Products
- id
- category_id
- name
- slug
- price
- stock
- description

### Carts
- id
- user_id (unique)

### Cart Items
- id
- cart_id
- product_id
- quantity

### Orders
- id
- user_id
- order_number
- total_price
- status
- shipping_name
- shipping_phone
- shipping_address

### Order Items
- id
- order_id
- product_id
- price
- quantity
- subtotal

---

## 🔒 Security Features

- Auth middleware protection
- Ownership validation for cart & orders
- Admin route separation
- Database transaction protection
- Stock validation before deduction
- Concurrency-safe checkout

---

## ⚙️ Installation

```bash
git clone https://github.com/your-username/your-repo.git
cd your-repo
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

---

## 📧 Mail Configuration (Local Testing)

In `.env`:

```
MAIL_MAILER=log
```

Emails will be written to:

```
storage/logs/laravel.log
```

---

## 🏗 Tech Stack

- Laravel 12 (PHP framework)
- Laravel Breeze (Authentication)
- PHP 8+ (PHP)
- Tailwind (CSS)
- MySQL (Database)

---

## 📈 Future Improvements

- Payment Gateway Integration (Midtrans / Stripe)
- Coupon / Discount System
- PDF Invoice attachment
- Queue-based email sending
- Order tracking system
- REST API support
- Guest cart merge
- Webhook-based payment confirmation

---

## 🎯 Project Purpose

This project was built to demonstrate:

- Real-world E-Commerce architecture
- Clean Laravel best practices
- Database-level stock protection
- Transaction safety
- Scalable cart system
- Production-grade backend logic

---

## 🏆 Author

Built with focus on clean structure, scalability, and professional backend practices.

---

## 📄 License

This project is open-sourced for learning and portfolio purposes.