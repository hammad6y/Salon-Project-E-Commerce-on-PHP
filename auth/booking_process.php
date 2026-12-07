<?php require __DIR__.'/../includes/config.php'; require __DIR__.'/../includes/booking_lib.php';
require_role(['customer','admin','receptionist']);
if($_SERVER['REQUEST_METHOD']!=='POST'||!csrf_ok()){ header('Location: booking.php'); exit; }
function back($m,$ok=false){ header('Location: booking.php?'.($ok?'ok':'err').'='.urlencode($m)); exit; }
$name=clean($_POST['name']??''); $phone=clean($_POST['phone']??''); $g=$_POST['gender']??'';
if($name===''||!preg_match('/^[0-9+\- ]{7,20}$/',$phone)||!in_array($g,['Male','Female'],true)){ back('Check name, phone and gender'); }
$names=db()->query('SELECT name FROM services')->fetchAll(PDO::FETCH_COLUMN);
$extra=implode(', ',array_intersect((array)($_POST['extra']??[]),$names));
$email=null;
if($_SESSION['role']==='customer'){
  $q=db()->prepare('SELECT id FROM clients WHERE user_id=?'); $q->execute([$_SESSION['uid']]); $cid=$q->fetchColumn();
  $m=db()->prepare('SELECT email FROM users WHERE id=?'); $m->execute([$_SESSION['uid']]); $email=$m->fetchColumn();
  if($cid) db()->prepare('UPDATE clients SET name=?,phone=?,gender=? WHERE id=?')->execute([$name,$phone,$g,$cid]);
  else { db()->prepare('INSERT INTO clients(user_id,name,phone,email,gender) VALUES(?,?,?,?,?)')->execute([$_SESSION['uid'],$name,$phone,$email,$g]); $cid=db()->lastInsertId(); }
} else {
  $q=db()->prepare('SELECT id FROM clients WHERE phone=? LIMIT 1'); $q->execute([$phone]); $cid=$q->fetchColumn();
  if(!$cid){ db()->prepare('INSERT INTO clients(name,phone,gender) VALUES(?,?,?)')->execute([$name,$phone,$g]); $cid=db()->lastInsertId(); }
}
[$ok,$msg]=make_booking((int)$cid,(int)($_POST['service_id']??0),(string)($_POST['date']??''),(string)($_POST['time']??''),$extra,clean($_POST['notes']??''));
back($msg,$ok);
