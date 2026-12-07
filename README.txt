ELEGANCE SALON - SETUP (XAMPP)
1. Copy folder "salon" to C:\xampp\htdocs\salon ; start Apache + MySQL.
2. phpMyAdmin: DROP old elegance_salon database if you imported earlier, then import database.sql (single file, everything included).
3. Edit includes/config.php only if your MySQL user/password differ.
4. Open http://localhost/salon/   (admin: http://localhost/salon/auth/adminlogin.php)
DEMO LOGINS: admin/Admin@123 | reception/Reception@123 | stylist1/Stylist@123 | stylist2/Stylist@123. Change every demo password immediately after first login; do not deploy with these credentials.
Customers register at auth/register.php and book at auth/booking.php.
ADMIN PANEL: admin/dashboard.php (Appointments, Calendar, Clients, Billing, Inventory, Stock Orders, Product Orders, Suppliers, Staff, Reports, Users, Content, Feedback)
Email: confirmation + reminders use PHP mail(); configure SMTP in php.ini. Schedule: php cron/reminders.php
SMS needs a provider (e.g. Twilio) - not included.

PRODUCT CHECKOUT: The Products page now includes a Cash on Delivery checkout. Orders are saved automatically in customer_orders and customer_order_items tables on first checkout; no separate SQL import is required. Configure the database connection in includes/config.php.

QUALITY / OPERATIONS NOTES
- Admin > Product Orders manages online Cash on Delivery orders; Stock Orders remains for salon inventory purchasing.
- Replace the demo contact email/phone/address in headerfooter/header.php and headerfooter/footer.php with the salon's real details before launch.
- Set your real social profile URLs in contact.php (SITE_LINKS) before launch.
- This project uses Asia/Karachi for PHP date/time calculations.
