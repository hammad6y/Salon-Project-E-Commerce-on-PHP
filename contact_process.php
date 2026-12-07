<?php require __DIR__.'/includes/config.php';
if($_SERVER['REQUEST_METHOD']!=='POST'||!csrf_ok()){ header('Location: contact.php?err=1'); exit; }
$n=clean($_POST['name']??''); $e=filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL); $m=clean($_POST['message']??'');
if($n===''||!$e||$m===''||mb_strlen($m)>3000){ header('Location: contact.php?err=1'); exit; }
db()->prepare('INSERT INTO feedback(name,email,phone,topic,message) VALUES(?,?,?,?,?)')->execute([$n,$e,clean($_POST['phone']??''),clean($_POST['topic']??''),$m]);
header('Location: contact.php?sent=1');
