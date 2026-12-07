# Elegance Salon – Salon Management & E-Commerce System (PHP & MySQL)

A full-stack web application built with PHP and MySQL for managing salon appointments, staff schedules, inventory, billing, and online Cash on Delivery (COD) product orders.

## Key Features
* **Multi-Role Admin Dashboard (`admin/dashboard.php`):** Manage Appointments, Calendar, Clients, Billing, Inventory, Stock Orders, Product Orders, Suppliers, Staff, Reports, Users, Content, and Customer Feedback.
* **E-Commerce & COD Checkout (`products.php`, `place_order.php`):** Customers can browse salon products and place Cash on Delivery orders. Orders are automatically logged into `customer_orders` and `customer_order_items` tables upon checkout and managed under **Admin > Product Orders**.
* **Customer Portal & Booking (`auth/`):** Dedicated registration (`auth/register.php`) and online appointment booking (`auth/booking.php`).
* **Service Packages (`packages.php`):** Browse and book curated salon service packages.
* **Automated Reminders (`cron/reminders.php`):** Scheduled script for sending appointment confirmations and reminders via PHP `mail()`.
* **Timezone Configured:** Set to `Asia/Karachi` for accurate local date and time calculations.

---

## Local Setup & Installation (XAMPP)

### 1. Place Project in `htdocs`
Clone or copy the project folder into your XAMPP `htdocs` directory named `salon`:
```bash
cd C:\xampp\htdocs
git clone https://github.com salon
```
Start **Apache** and **MySQL** from the **XAMPP Control Panel**.

### 2. Import the Database
1. Open `http://localhost/phpmyadmin` in your browser.
2. *(Optional)* If you have an existing `elegance_salon` database from an earlier setup, **DROP** it first.
3. Click **Import**, select `database.sql` from the root project folder, and click **Go** (the SQL file creates the `elegance_salon` database and all required tables automatically).

### 3. Verify Database Configuration
Open `includes/config.php` and update the MySQL credentials only if your local setup differs from the XAMPP defaults (`root` with an empty password).

### 4. Access the Application
* **Customer Website:** `http://localhost/salon/`
* **Admin / Staff Login:** `http://localhost/salon/auth/adminlogin.php`

---

## Demo Login Credentials

> **Security Warning:** Change all default passwords immediately after your first login. Do not deploy to a live server with these credentials.

| Role | Username | Password |
| :--- | :--- | :--- |
| **Admin** | `admin` | `Admin@123` |
| **Reception** | `reception` | `Reception@123` |
| **Stylist 1** | `stylist1` | `Stylist@123` |
| **Stylist 2** | `stylist2` | `Stylist@123` |

---

## Operations & Pre-Launch Checklist
* **Order Management:** **Admin > Product Orders** handles customer Cash on Delivery orders, while **Stock Orders** manages internal salon inventory purchasing.
* **Contact Details:** Replace the placeholder email, phone number, and address in `headerfooter/header.php` and `headerfooter/footer.php` before going live.
* **Social Links:** Update `SITE_LINKS` inside `contact.php` with your real social media URLs.
* **Email & Cron Reminders:** Configure SMTP in `php.ini` for PHP `mail()` notifications, and schedule `php cron/reminders.php` on your server for automated reminders. *(Note: SMS notifications require an external provider such as Twilio and are not included out of the box.)*
