<?php
const OPEN_H=9, CLOSE_H=20, STEP=30;
function svc(int $id){ $s=db()->prepare('SELECT * FROM services WHERE id=? AND is_active=1'); $s->execute([$id]); return $s->fetch(); }
function valid_date(string $d): bool { $x=DateTime::createFromFormat('Y-m-d',$d); return $x && $x->format('Y-m-d')===$d; }
// first stylist with no overlapping booking (preferred stylist first)
function free_stylist(string $s,string $e,int $pref=0,int $exclude=0){
  $q="SELECT u.id FROM users u WHERE u.role='stylist' AND u.is_active=1 AND NOT EXISTS
      (SELECT 1 FROM appointments a WHERE a.stylist_id=u.id AND a.status='booked' AND a.id<>? AND a.start_at<? AND a.end_at>?)
      ORDER BY (u.id=?) DESC, u.id LIMIT 1";
  $st=db()->prepare($q); $st->execute([$exclude,$e,$s,$pref]); return $st->fetchColumn();
}
// Lock stylist rows inside a transaction so simultaneous bookings cannot claim the same slot.
function lock_stylists(): void {
  db()->query("SELECT id FROM users WHERE role='stylist' AND is_active=1 ORDER BY id FOR UPDATE")->fetchAll(PDO::FETCH_COLUMN);
}
function slots(string $date,int $dur,int $exclude=0): array {
  $out=[]; if(!valid_date($date)) return $out;
  for($m=OPEN_H*60; $m+$dur<=CLOSE_H*60; $m+=STEP){
    $s=sprintf('%s %02d:%02d:00',$date,intdiv($m,60),$m%60);
    if(strtotime($s)<=time()) continue;
    $e=date('Y-m-d H:i:s',strtotime($s)+$dur*60);
    if(free_stylist($s,$e,0,$exclude)) $out[]=substr($s,11,5);
  } return $out;
}
// returns [bool ok, string message]
function make_booking(int $client,int $sid,string $date,string $time,string $extra,string $notes){
  $sv=svc($sid); if(!$sv||!valid_date($date)||!preg_match('/^\d{2}:\d{2}$/',$time)) return [false,'Invalid service or date'];
  $s="$date $time:00"; if(strtotime($s)<=time()) return [false,'Choose a future time'];
  $e=date('Y-m-d H:i:s',strtotime($s)+$sv['duration_min']*60);
  $pdo=db(); $pdo->beginTransaction();
  try {
    lock_stylists();
    $p=$pdo->prepare('SELECT pref_stylist_id FROM clients WHERE id=?'); $p->execute([$client]);
    $sty=free_stylist($s,$e,(int)$p->fetchColumn());
    if(!$sty){ $pdo->rollBack(); return [false,'That slot was just taken. Pick another.']; }
    $pdo->prepare('INSERT INTO appointments(client_id,service_id,stylist_id,start_at,end_at,extra_services,notes) VALUES(?,?,?,?,?,?,?)')
       ->execute([$client,$sid,$sty,$s,$e,$extra?:null,$notes?:null]);
    $pdo->commit();
  } catch(Throwable $ex) {
    if($pdo->inTransaction()) $pdo->rollBack();
    throw $ex;
  }
  notify_booking($client,$sv['name'],$s); return [true,'Appointment booked'];
}
// Confirmation email (needs working mail/SMTP; fails silently on localhost)
function notify_booking(int $client,string $service,string $when){
  $c=db()->prepare('SELECT name,email FROM clients WHERE id=?'); $c->execute([$client]); $c=$c->fetch();
  if($c && $c['email']) @mail($c['email'],'Appointment confirmed - Elegance Salon',"Hi {$c['name']},\nYour $service appointment is booked for $when.\nThank you!");
}
function get_appt(int $id){
  $s=db()->prepare('SELECT a.*,c.user_id AS cuser,c.name AS cname,sv.duration_min FROM appointments a JOIN clients c ON c.id=a.client_id JOIN services sv ON sv.id=a.service_id WHERE a.id=?');
  $s->execute([$id]); return $s->fetch();
}
function can_touch(array $a,string $act): bool {
  $r=$_SESSION['role']??''; $u=$_SESSION['uid']??0;
  if(in_array($r,['admin','receptionist'],true)) return true;
  if($r==='customer') return $a['cuser']==$u && in_array($act,['cancel','reschedule'],true);
  if($r==='stylist')  return $a['stylist_id']==$u && $act==='complete';
  return false;
}
