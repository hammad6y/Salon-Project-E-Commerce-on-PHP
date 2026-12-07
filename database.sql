-- Elegance Salon database (Stage 1). Import in phpMyAdmin.
CREATE DATABASE IF NOT EXISTS elegance_salon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE elegance_salon;

CREATE TABLE users(
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(30) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','receptionist','stylist','customer') NOT NULL DEFAULT 'customer',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE services(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  price DECIMAL(10,2) NOT NULL,
  duration_min INT NOT NULL DEFAULT 60,
  is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE feedback(
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100), email VARCHAR(120), phone VARCHAR(30), topic VARCHAR(60),
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO users(username,email,password,role) VALUES
('admin','admin@elegance.test','$2y$10$AdXv7TxhYQrake38oOy/teR7EVxO6L.vRYfzxs2sKu9rXAsWqV/Am','admin'),
('reception','reception@elegance.test','$2y$10$MXcvJH2.PQuXEwNGrAYoReEoKLhsSrlJc32owK0YTf00KSW8BUwQm','receptionist'),
('stylist1','stylist@elegance.test','$2y$10$ouRfaa2u3fvm6YrWdKzX6.H1PWLBL.9N1ytsGjRxTFDWfdM7pmyRy','stylist');

INSERT INTO services(name,price,duration_min) VALUES
('Haircut',1500,45),('Hair Styling',2500,60),('Facial',2000,60),('Makeup',8000,90),
('Manicure',1500,45),('Pedicure',1800,60),('Hair Coloring',5000,120),('Bridal Package',50000,240);
CREATE TABLE IF NOT EXISTS clients(
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL UNIQUE,
  name VARCHAR(100) NOT NULL, phone VARCHAR(30) NOT NULL, email VARCHAR(120) NULL,
  gender ENUM('Male','Female') NULL,
  pref_stylist_id INT NULL, pref_service_id INT NULL, notes TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(phone),
  FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY(pref_stylist_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY(pref_service_id) REFERENCES services(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS appointments(
  id INT AUTO_INCREMENT PRIMARY KEY,
  client_id INT NOT NULL, service_id INT NOT NULL, stylist_id INT NULL,
  start_at DATETIME NOT NULL, end_at DATETIME NOT NULL,
  extra_services VARCHAR(255) NULL, notes TEXT NULL, reminded TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('booked','completed','cancelled') NOT NULL DEFAULT 'booked',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(start_at), INDEX(stylist_id,start_at),
  FOREIGN KEY(client_id) REFERENCES clients(id) ON DELETE CASCADE,
  FOREIGN KEY(service_id) REFERENCES services(id),
  FOREIGN KEY(stylist_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
INSERT IGNORE INTO users(username,email,password,role) VALUES('stylist2','stylist2@elegance.test','$2y$10$ouRfaa2u3fvm6YrWdKzX6.H1PWLBL.9N1ytsGjRxTFDWfdM7pmyRy','stylist');

-- ===== Inventory, staff, billing, content =====
CREATE TABLE IF NOT EXISTS suppliers(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,phone VARCHAR(30),email VARCHAR(120),address VARCHAR(255)) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS inventory(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,category VARCHAR(50),
  qty INT NOT NULL DEFAULT 0,min_qty INT NOT NULL DEFAULT 5,unit_cost DECIMAL(10,2) NOT NULL DEFAULT 0,sell_price DECIMAL(10,2) NOT NULL DEFAULT 0,supplier_id INT NULL,
  FOREIGN KEY(supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS inventory_log(id INT AUTO_INCREMENT PRIMARY KEY,item_id INT NOT NULL,change_qty INT NOT NULL,reason VARCHAR(100),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY(item_id) REFERENCES inventory(id) ON DELETE CASCADE) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS purchase_orders(id INT AUTO_INCREMENT PRIMARY KEY,item_id INT NOT NULL,supplier_id INT NULL,qty INT NOT NULL,unit_cost DECIMAL(10,2) NOT NULL DEFAULT 0,
  status ENUM('pending','received') NOT NULL DEFAULT 'pending',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY(item_id) REFERENCES inventory(id) ON DELETE CASCADE,FOREIGN KEY(supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS staff_profiles(user_id INT PRIMARY KEY,full_name VARCHAR(100),phone VARCHAR(30),commission_rate DECIMAL(5,2) NOT NULL DEFAULT 10,
  FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS shifts(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,shift_date DATE NOT NULL,start_time TIME NOT NULL,end_time TIME NOT NULL,task VARCHAR(150),
  INDEX(shift_date),FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS invoices(id INT AUTO_INCREMENT PRIMARY KEY,client_id INT NOT NULL,appointment_id INT NULL UNIQUE,total DECIMAL(10,2) NOT NULL DEFAULT 0,paid DECIMAL(10,2) NOT NULL DEFAULT 0,
  status ENUM('unpaid','partial','paid') NOT NULL DEFAULT 'unpaid',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY(client_id) REFERENCES clients(id) ON DELETE CASCADE,FOREIGN KEY(appointment_id) REFERENCES appointments(id) ON DELETE SET NULL) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS invoice_items(id INT AUTO_INCREMENT PRIMARY KEY,invoice_id INT NOT NULL,description VARCHAR(150) NOT NULL,item_id INT NULL,qty INT NOT NULL DEFAULT 1,price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY(invoice_id) REFERENCES invoices(id) ON DELETE CASCADE) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS payments(id INT AUTO_INCREMENT PRIMARY KEY,invoice_id INT NOT NULL,amount DECIMAL(10,2) NOT NULL,method ENUM('cash','card','online') NOT NULL DEFAULT 'cash',paid_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY(invoice_id) REFERENCES invoices(id) ON DELETE CASCADE) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS site_content(k VARCHAR(50) PRIMARY KEY,v TEXT) ENGINE=InnoDB;

INSERT INTO suppliers(name,phone,email,address) VALUES('Beauty Wholesale Karachi','0300-1111111','sales@beautywholesale.test','Saddar, Karachi'),('Glow Supplies','0321-2222222','info@glow.test','Gulshan, Karachi');
INSERT INTO inventory(name,category,qty,min_qty,unit_cost,sell_price,supplier_id) VALUES
('Shampoo 1L','Hair',20,5,400,700,1),('Hair Color Tube','Hair',12,5,350,0,1),('Facial Cream','Skin',8,4,600,1000,2),('Nail Polish','Nails',15,5,150,300,2),('Hair Serum','Hair',3,5,500,900,1);
INSERT IGNORE INTO staff_profiles(user_id,full_name,phone,commission_rate) SELECT id,username,'',10 FROM users WHERE role IN('stylist','receptionist');
INSERT INTO site_content(k,v) VALUES('contact_email','info@elegancesalon.test'),('contact_phone','0300-0000000'),('contact_address','Clifton, Karachi, Pakistan'),('about_text','Elegance Salon - hair, beauty and bridal services.');

-- Online product orders (Cash on Delivery)
CREATE TABLE IF NOT EXISTS customer_orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_user_id INT NULL,
  customer_name VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  email VARCHAR(120) NOT NULL,
  delivery_address TEXT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  payment_method VARCHAR(40) NOT NULL DEFAULT 'Cash on Delivery',
  status VARCHAR(30) NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(status), INDEX(created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS customer_order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(150) NOT NULL,
  qty INT NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY(order_id) REFERENCES customer_orders(id) ON DELETE CASCADE,
  INDEX(product_id)
) ENGINE=InnoDB;
