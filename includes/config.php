<?php
// Database settings - edit for your XAMPP/WAMP
define('DB_HOST','localhost'); define('DB_NAME','elegance_salon');
define('DB_USER','root');      define('DB_PASS','');
date_default_timezone_set('Asia/Karachi');
if (session_status()===PHP_SESSION_NONE) {
  ini_set('session.use_strict_mode', '1');
  ini_set('session.use_only_cookies', '1');
  session_set_cookie_params([
    'lifetime'=>0, 'path'=>'/', 'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly'=>true, 'samesite'=>'Lax'
  ]);
  session_start();
}
function db(): PDO {
  static $p=null;
  if(!$p){ $p=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,
    [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]); }
  return $p;
}
function e($s){ return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8'); }
function clean($s){ return trim(strip_tags((string)$s)); }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf_ok(): bool { return isset($_POST['csrf'],$_SESSION['csrf']) && hash_equals($_SESSION['csrf'],$_POST['csrf']); }
function login_user(array $u){ session_regenerate_id(true);
  $_SESSION['uid']=$u['id']; $_SESSION['name']=$u['username']; $_SESSION['role']=$u['role']; }
// Usage: require_role(['admin','receptionist']);
function require_role(array $roles){
  if(empty($_SESSION['uid'])||!in_array($_SESSION['role'],$roles,true)){ header('Location: /salon/auth/login.php'); exit; } }
function go_dashboard(string $role){
  header('Location: '.($role==='customer'?'/salon/auth/booking.php':'/salon/admin/dashboard.php')); exit; }
