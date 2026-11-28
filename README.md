<div align="center">

# 💎 PHIROM LUXE — Mini E-Commerce Platform

**A Modern, Bilingual (Khmer/English) E-Commerce Web Application with Dark Mode & QR Payment Simulation**

[![PHP](https://img.shields.io/badge/PHP-7.4%20%2F%208.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap 5](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![jQuery](https://img.shields.io/badge/jQuery-AJAX-0769AD?style=for-the-badge&logo=jquery&logoColor=white)](https://jquery.com/)
[![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](#license)

</div>

---

## 📖 Overview

**PHIROM LUXE** is a full-featured e-commerce web application developed using native **PHP and MySQL**. Designed with an elegant **Luxe Dark Theme**, the platform provides an intuitive shopping experience for customers and a comprehensive administrative dashboard for store managers.

The system features dynamic cart management with real-time AJAX interactions, full bilingual support (**Khmer & English**), database-driven user sessions, and a realistic QR-code payment simulation checkout workflow.

<!-- 📸 PROJECT SCREENSHOT SHOWCASE -->
<p align="center">
  <img src="assets/banner.jpg" alt="PHIROM LUXE Banner" width="100%" style="border-radius: 8px;" />
</p>

---

## ✨ Key Features

### 🛍️ Customer Storefront (Frontend)

- **🌙 Luxe Dark Mode Theme:** Premium, high-contrast user interface built with Bootstrap 5.
- **🌐 Full Bilingual Support:** Seamless switching between **Khmer (KH)** and **English (EN)** across all products and interface elements.
- **🛒 Dynamic Database Cart:**
    - Cart contents persist in the MySQL database per authenticated customer.
    - Asynchronous (AJAX) item quantity adjustment and instant deletion without full page reloads.
- **💳 Checkout & Payment Simulation:**
    - Multi-step checkout with delivery address and customer contact validation.
    - Realistic QR code payment simulation with order summary and automated transaction processing.
- **🔒 Customer Authentication:** Complete login and registration workflow with BCrypt hashed passwords.

### 🔐 Administrative Dashboard (Backend)

- **📊 Business Analytics:** Real-time summary metrics covering total revenue, order count, and catalog volume.
- **📦 Multi-Tenant Product Management:**
    - Complete CRUD operations (Create, Read, Update, Delete) for products.
    - Store administrators manage and track inventory for their assigned products.
- **📑 Order Fulfillment:** Review incoming customer orders, detailed item breakdowns, and track order statuses (`Pending`, `Shipped`, `Completed`, `Cancelled`).

---

## 🛠️ Technology Stack

| Layer                 | Technology                                                       |
| :-------------------- | :--------------------------------------------------------------- |
| **Backend**           | Native PHP (OOP / Procedural, MySQLi Prepared Statements)        |
| **Database**          | MySQL / MariaDB (`utf8mb4_unicode_ci` for Khmer Unicode support) |
| **Frontend**          | HTML5, CSS3, JavaScript (ES6+), jQuery (AJAX Cart Actions)       |
| **UI Framework**      | Bootstrap 5.3, Bootstrap Icons, Google Fonts (_Kantumruy Pro_)   |
| **Local Environment** | Apache Web Server (XAMPP)                                        |

---

## 📁 Project Structure

```text
ecommerce_site/
├── admin/                  # Administrative backend dashboard & controllers
├── assets/                 # CSS stylesheets, JavaScript files, and site icons
├── lang/                   # Localization dictionaries (en.php, kh.php)
├── templates/              # Reusable layout templates (header.php, footer.php)
├── uploads/                # Stored product and payment QR images
├── cart.php                # Customer shopping cart view
├── cart_actions.php        # Asynchronous (AJAX) cart handler
├── checkout.php            # Customer shipping info form
├── config.php              # Database connection & global session settings
├── customer_login.php      # Customer authentication entry
├── customer_register.php   # Customer account registration
├── ecommerce_db.sql        # Database schema and seed sample data
├── index.php               # Storefront homepage catalog
├── login.php               # Administrative backend login
├── payment.php             # Payment review & QR code simulation
├── payment_handler.php     # Transaction commit & order placement handler
├── product.php             # Single product detail view
└── README.md               # Project documentation
```

---

## 🚀 Getting Started

Follow the instructions below to run this project locally.

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL/MariaDB with PHP 7.4 or 8.0+)
- A modern web browser

### Installation Steps

1. **Clone or Move the Repository**  
   Place the project inside your Apache `htdocs` folder:

    ```bash
    git clone https://github.com/reabphirom002/ecommerce-site.git ecommerce_site
    ```

    _(Or place it inside `C:\xampp\htdocs\ResearchProject\ecommerce_site`)_

2. **Database Setup**
    - Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
    - Create a new database named **`ecommerce_db`** with collation `utf8mb4_unicode_ci`.
    - Click on the **Import** tab.
    - Choose the file **`ecommerce_db.sql`** located in the root directory and click **Import**.

3. **Verify Database Configuration**
    - Open `config.php` and verify the credentials match your local MySQL settings:
        ```php
        $DB_HOST = 'localhost';
        $DB_USER = 'root';
        $DB_PASS = '';
        $DB_NAME = 'ecommerce_db';
        ```

4. **Launch the Application**
    - **Customer Storefront:** `http://localhost/ResearchProject/ecommerce_site/`
    - **Admin Panel Login:** `http://localhost/ResearchProject/ecommerce_site/login.php`

---

## 🔑 Demo Accounts

### 👑 Admin Access

- **Username / Email:** `admin.prmg@gmail.com`
- **Password:** `adminprmg2050`

### 👤 Customer Access

- **Email:** `user@gmail.com`
- **Password:** _Available via registration or use existing seeded credentials_

---

## 🌟 Future Roadmap

- [ ] Category filtering and dynamic brand tags
- [ ] Product rating & customer review system
- [ ] Live inventory stock deduction upon completed orders
- [ ] Integration with live payment gateways (e.g., Bakong KHQR, Stripe)

---

## 📄 License

This project is licensed under the **MIT License** - open for educational and personal use.
