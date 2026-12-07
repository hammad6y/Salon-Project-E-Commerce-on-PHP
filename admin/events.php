<?php require __DIR__.'/../includes/config.php'; require_role(['admin','receptionist','stylist']);
header('Content-Type: application/json'); $r=$_SESSION['role']; $u=(int)$_SESSION['uid'];
$s=substr((string)($_GET['start']??''),0,10); $e=substr((string)($_GET['end']??''),0,10); $out=[];
if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$s)||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$e)){ echo '[]'; exit; }
$q=db()->prepare("SELECT a.id,a.start_at,a.end_at,a.status,c.name cn,sv.name sn,u.username sty FROM appointments a JOIN clients c ON c.id=a.client_id JOIN services sv ON sv.id=a.service_id LEFT JOIN users u ON u.id=a.stylist_id
 WHERE a.status<>'cancelled' AND a.start_at<? AND a.end_at>=? ".($r==='stylist'?'AND a.stylist_id='.$u:''));
$q->execute([$e,$s]); foreach($q as $a) $out[]=['title'=>$a['sn'].' - '.$a['cn'].' ('.$a['sty'].')','start'=>str_replace(' ','T',$a['start_at']),'end'=>str_replace(' ','T',$a['end_at']),'color'=>$a['status']==='completed'?'#54845b':'#8a5a6b'];
$q=db()->prepare('SELECT sh.*,u.username FROM shifts sh JOIN users u ON u.id=sh.user_id WHERE sh.shift_date BETWEEN ? AND ? '.($r==='stylist'?'AND sh.user_id='.$u:''));
$q->execute([$s,$e]); foreach($q as $a) $out[]=['title'=>'Shift: '.$a['username'].($a['task']?' - '.$a['task']:''),'start'=>$a['shift_date'].'T'.$a['start_time'],'end'=>$a['shift_date'].'T'.$a['end_time'],'color'=>'#6c757d'];
echo json_encode($out);
