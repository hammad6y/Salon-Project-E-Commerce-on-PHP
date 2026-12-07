<?php require __DIR__.'/_layout.php'; page_head('Dashboard'); $r=$_SESSION['role'];
$c=fn($sql)=>db()->query($sql)->fetchColumn(); $own=$r==='stylist'?' AND stylist_id='.(int)$_SESSION['uid']:''; ?>
<div class="row g-3 mb-4">
<?php $cards=["Today's appointments"=>"SELECT COUNT(*) FROM appointments WHERE DATE(start_at)=CURDATE() AND status='booked'$own",
 'Upcoming'=>"SELECT COUNT(*) FROM appointments WHERE start_at>NOW() AND status='booked'$own"];
 if($r!=='stylist'){ $cards['Clients']="SELECT COUNT(*) FROM clients"; $cards["Today's revenue"]="SELECT COALESCE(SUM(amount),0) FROM payments WHERE DATE(paid_at)=CURDATE()"; }
 foreach($cards as $l=>$q): ?><div class="col-6 col-md-3"><div class="card p-3"><small class="text-muted"><?=e($l)?></small><h2><?=e($c($q))?></h2></div></div><?php endforeach; ?></div>
<h6>Alerts</h6><div class="list-group">
<?php $n=0; $tm=$c("SELECT COUNT(*) FROM appointments WHERE DATE(start_at)=DATE_ADD(CURDATE(),INTERVAL 1 DAY) AND status='booked'$own");
 if($tm){ $n++; echo '<a class="list-group-item" href="appointments.php?date='.date('Y-m-d',strtotime('+1 day')).'">'.$tm.' appointment(s) tomorrow</a>'; }
 if($r==='admin'){ $low=$c('SELECT COUNT(*) FROM inventory WHERE qty<=min_qty'); if($low){ $n++; echo '<a class="list-group-item list-group-item-warning" href="inventory.php">'.$low.' item(s) low on stock</a>'; }
   $po=$c("SELECT COUNT(*) FROM purchase_orders WHERE status='pending'"); if($po){ $n++; echo '<a class="list-group-item" href="orders.php">'.$po.' pending purchase order(s)</a>'; } }
 if($r!=='stylist'){ $up=$c("SELECT COUNT(*) FROM invoices WHERE status<>'paid' AND total>0"); if($up){ $n++; echo '<a class="list-group-item list-group-item-danger" href="invoices.php?status=unpaid">'.$up.' invoice(s) with pending payment</a>'; } }
 if(!$n) echo '<div class="list-group-item text-muted">No alerts</div>'; ?></div>
<?php page_foot();
