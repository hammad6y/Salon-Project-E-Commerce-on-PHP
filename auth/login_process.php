<?php
require __DIR__ . '/../includes/config.php';

$isStaffLogin = !empty($_POST['staff']);
$loginPage = $isStaffLogin ? 'adminlogin.php' : 'login.php';
$next = (!$isStaffLogin && ($_POST['next'] ?? '') === 'checkout') ? 'checkout' : '';

function return_to_login(string $page, string $error, string $next = ''): void {
    $query = ['err' => $error];
    if ($next === 'checkout') {
        $query['next'] = 'checkout';
    }
    header('Location: ' . $page . '?' . http_build_query($query));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok()) {
    return_to_login($loginPage, 'request', $next);
}

$identifier = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');
if ($identifier === '' || $password === '') {
    return_to_login($loginPage, 'credentials', $next);
}

// Login is intentionally read-only: it only looks up an existing account.
// Account creation happens exclusively in register_process.php.
$stmt = db()->prepare('SELECT id, username, email, password, role, is_active FROM users WHERE username = ? OR email = ? LIMIT 1');
$stmt->execute([$identifier, $identifier]);
$user = $stmt->fetch();

if (!$user) {
    return_to_login($loginPage, 'missing', $next);
}
if (!(int)$user['is_active']) {
    return_to_login($loginPage, 'inactive', $next);
}
if (!password_verify($password, $user['password'])) {
    return_to_login($loginPage, 'password', $next);
}

$isStaffAccount = in_array($user['role'], ['admin', 'receptionist', 'stylist'], true);
if ($isStaffAccount !== $isStaffLogin || (!$isStaffLogin && $user['role'] !== 'customer')) {
    return_to_login($loginPage, 'role', $next);
}

login_user($user);

if (!$isStaffLogin && $next === 'checkout') {
    header('Location: ../products.php#checkout');
    exit;
}

go_dashboard($user['role']);
