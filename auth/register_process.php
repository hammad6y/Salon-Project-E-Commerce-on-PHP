<?php
require __DIR__.'/../includes/config.php';
if($_SERVER['REQUEST_METHOD']!=='POST'||!csrf_ok()){ header('Location: register.php?err=Invalid+request'); exit; }
$u=clean($_POST['username']??''); $em=filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL); $pw=$_POST['password']??'';
if(!preg_match('/^[A-Za-z0-9_]{3,30}$/',$u)||!$em||strlen($pw)<8){ header('Location: register.php?err=Check+your+details'); exit; }
$c=db()->prepare('SELECT 1 FROM users WHERE username=? OR email=?'); $c->execute([$u,$em]);
if($c->fetch()){ header('Location: register.php?err=Username+or+email+already+used'); exit; }
db()->prepare("INSERT INTO users(username,email,password,role) VALUES(?,?,?,'customer')")
   ->execute([$u,$em,password_hash($pw,PASSWORD_DEFAULT)]);
header('Location: login.php?registered=1' . (($_POST['next'] ?? '') === 'checkout' ? '&next=checkout' : ''));
