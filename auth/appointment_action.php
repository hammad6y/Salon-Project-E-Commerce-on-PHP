<?php require __DIR__.'/../includes/config.php'; require __DIR__.'/../includes/booking_lib.php';
require_role(['customer','admin','receptionist','stylist']);
$back=(($_POST['back']??'')==='booking')?'booking.php':'../admin/appointments.php';
if($_SERVER['REQUEST_METHOD']!=='POST'||!csrf_ok()){ header("Location: $back"); exit; }
$act=$_POST['action']??''; $a=get_appt((int)($_POST['id']??0));
if(!$a||$a['status']!=='booked'||!can_touch($a,$act)){ header("Location: $back?err=Not+allowed"); exit; }
$msg='Done';
if($act==='cancel'||$act==='complete'){
  db()->prepare('UPDATE appointments SET status=? WHERE id=?')->execute([$act==='cancel'?'cancelled':'completed',$a['id']]);
} elseif($act==='reschedule'){
  $d=(string)($_POST['date']??''); $t=(string)($_POST['time']??'');
  if(!valid_date($d)||!preg_match('/^\d{2}:\d{2}$/',$t)||strtotime("$d $t:00")<=time()){ header("Location: $back?err=Invalid+time"); exit; }
  $s="$d $t:00"; $e=date('Y-m-d H:i:s',strtotime($s)+$a['duration_min']*60);
  $pdo=db(); $pdo->beginTransaction();
  try {
    lock_stylists();
    $sty=free_stylist($s,$e,(int)$a['stylist_id'],(int)$a['id']);
    if(!$sty){ $pdo->rollBack(); header("Location: $back?err=Slot+taken"); exit; }
    $pdo->prepare('UPDATE appointments SET start_at=?,end_at=?,stylist_id=? WHERE id=?')->execute([$s,$e,$sty,$a['id']]);
    $pdo->commit();
  } catch(Throwable $ex) {
    if($pdo->inTransaction()) $pdo->rollBack();
    throw $ex;
  }
  $msg='Rescheduled';
} else { header("Location: $back"); exit; }
header("Location: $back?ok=".urlencode($msg));
