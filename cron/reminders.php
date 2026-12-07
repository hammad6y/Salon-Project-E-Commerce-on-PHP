<?php // Run daily/hourly: php cron/reminders.php  (Windows Task Scheduler / cron). Emails need working mail().
require __DIR__.'/../includes/config.php';
if(PHP_SAPI!=='cli'&&($_SESSION['role']??'')!=='admin'){ http_response_code(403); exit('Forbidden'); }
$q=db()->query("SELECT a.id,a.start_at,c.name,c.email,sv.name sn,u.email semail FROM appointments a JOIN clients c ON c.id=a.client_id JOIN services sv ON sv.id=a.service_id LEFT JOIN users u ON u.id=a.stylist_id
 WHERE a.status='booked' AND a.reminded=0 AND a.start_at BETWEEN NOW() AND DATE_ADD(NOW(),INTERVAL 24 HOUR)"); $n=0;
foreach($q as $a){ $msg="Reminder: {$a['sn']} appointment at {$a['start_at']} - Elegance Salon.";
  if($a['email']) @mail($a['email'],'Appointment reminder',"Hi {$a['name']},\n$msg"); if($a['semail']) @mail($a['semail'],'Upcoming appointment',"Client {$a['name']}: $msg");
  db()->prepare('UPDATE appointments SET reminded=1 WHERE id=?')->execute([$a['id']]); $n++; }
echo "Reminders processed: $n\n";
