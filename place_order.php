<?php
require_once __DIR__ . '/includes/config.php';
if (empty($_SESSION['uid']) || (($_SESSION['role'] ?? '') !== 'customer')) {
    header('Location: auth/login.php?next=checkout');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok()) {
    http_response_code(400);
    exit('Invalid checkout request. Please return to your cart and try again.');
}
$name = clean($_POST['name'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$address = clean($_POST['address'] ?? '');
$items = json_decode($_POST['cart'] ?? '[]', true);
if ($name === '' || strlen($name) > 100 || !preg_match('/^[0-9+() .\-]{7,30}$/', $phone) || $address === '' || strlen($address) > 1000 || !$email || !is_array($items) || !$items || count($items) > 100) {
    http_response_code(422);
    exit('Please provide your name, valid email, phone, delivery address, and cart items.');
}
$catalog = [
  1=>['Premium Hair Styling Wax',1850], 2=>['Professional Hair Gel',1250],
  3=>['Men’s Fortifying Shampoo',1450], 4=>['Beard Growth Oil',2200],
  5=>['Men’s Charcoal Face Wash',1100], 6=>['Daily Hair Conditioner',1500],
  7=>['Beard Softening Cream',1750], 8=>['Men’s Shine Hair Serum',1950],
  9=>['Keratin Hair Mask',3200], 10=>['Hair Repair Shampoo',2100],
  11=>['Premium Hair Conditioner',2300], 12=>['Silk Shine Hair Serum',2450],
  13=>['Radiance Facial Cleanser',1900], 14=>['Rose Skin Moisturizer',2650],
  15=>['Hair Straightening Cream',2800], 16=>['Professional Hair Oil',2350]
];
$quantities = []; $valid = []; $total = 0;
foreach ($items as $item) {
    if (!is_array($item)) continue;
    $id = filter_var($item['id'] ?? null, FILTER_VALIDATE_INT);
    $qty = filter_var($item['q'] ?? null, FILTER_VALIDATE_INT);
    if (!$id || !isset($catalog[$id]) || !$qty || $qty < 1) continue;
    $quantities[$id] = ($quantities[$id] ?? 0) + $qty;
}
foreach ($quantities as $id => $qty) {
    if ($qty > 10) { http_response_code(422); exit('A product quantity cannot exceed 10. Please update your cart.'); }
    [$productName, $price] = $catalog[$id];
    $valid[] = [$id, $productName, $qty, $price];
    $total += $qty * $price;
}
if (!$valid) { http_response_code(422); exit('Your cart is empty or contains invalid items.'); }
try {
    $pdo = db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS customer_orders (
      id INT AUTO_INCREMENT PRIMARY KEY, customer_user_id INT NULL, customer_name VARCHAR(100) NOT NULL,
      phone VARCHAR(30) NOT NULL, email VARCHAR(120) NOT NULL,
      delivery_address TEXT NOT NULL, total DECIMAL(10,2) NOT NULL,
      payment_method VARCHAR(40) NOT NULL DEFAULT 'Cash on Delivery',
      status VARCHAR(30) NOT NULL DEFAULT 'pending',
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");
    // Add the account link safely for databases created by an earlier version.
    $columnCheck = $pdo->prepare("SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'customer_orders' AND COLUMN_NAME = 'customer_user_id'");
    $columnCheck->execute();
    if (!$columnCheck->fetchColumn()) {
        $pdo->exec('ALTER TABLE customer_orders ADD COLUMN customer_user_id INT NULL AFTER id');
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS customer_order_items (
      id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL,
      product_id INT NOT NULL, product_name VARCHAR(150) NOT NULL,
      qty INT NOT NULL, unit_price DECIMAL(10,2) NOT NULL,
      FOREIGN KEY(order_id) REFERENCES customer_orders(id) ON DELETE CASCADE
    ) ENGINE=InnoDB");
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('INSERT INTO customer_orders(customer_user_id,customer_name,phone,email,delivery_address,total) VALUES(?,?,?,?,?,?)');
    $stmt->execute([(int)$_SESSION['uid'],$name,$phone,$email,$address,$total]);
    $orderId = (int)$pdo->lastInsertId();
    $line = $pdo->prepare('INSERT INTO customer_order_items(order_id,product_id,product_name,qty,unit_price) VALUES(?,?,?,?,?)');
    foreach ($valid as [$id,$productName,$qty,$price]) $line->execute([$orderId,$id,$productName,$qty,$price]);
    $pdo->commit();
    header('Location: products.php#order-success-' . $orderId); exit;
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
    error_log('Product checkout failed: '.$e->getMessage());
    http_response_code(500); exit('We could not place your order right now. Please try again.');
}
