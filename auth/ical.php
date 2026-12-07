<?php require __DIR__.'/../includes/config.php'; require_role(['customer','admin','receptionist','stylist']);
$r=$_SESSION['role']; $u=(int)$_SESSION['uid']; $w="a.status='booked' AND a.start_at>=DATE_SUB(NOW(),INTERVAL 1 DAY)";
if($r==='stylist') $w.=" AND a.stylist_id=$u"; if($r==='customer') $w.=" AND c.user_id=$u";
$q=db()->query("SELECT a.id,a.start_at,a.end_at,sv.name sn,c.name cn FROM appointments a JOIN clients c ON c.id=a.client_id JOIN services sv ON sv.id=a.service_id WHERE $w ORDER BY a.start_at");
header('Content-Type: text/calendar; charset=utf-8'); header('Content-Disposition: attachment; filename="elegance-appointments.ics"');
$t=fn($d)=>date('Ymd\THis',strtotime($d)); $x=fn($s)=>addcslashes($s,",;\\");
echo "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//Elegance Salon//EN\r\n";
foreach($q as $a) echo "BEGIN:VEVENT\r\nUID:appt{$a['id']}@elegance-salon\r\nDTSTAMP:".gmdate('Ymd\THis\Z')."\r\nDTSTART:".$t($a['start_at'])."\r\nDTEND:".$t($a['end_at'])."\r\nSUMMARY:".$x($a['sn'].' - '.$a['cn'])."\r\nEND:VEVENT\r\n";
echo "END:VCALENDAR\r\n";
