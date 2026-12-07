<?php require __DIR__.'/_layout.php'; page_head('Appointments');
$d=$_GET['date']??''; $s=$_GET['status']??''; $w=[]; $p=[];
if($_SESSION['role']==='stylist'){ $w[]='a.stylist_id=?'; $p[]=$_SESSION['uid']; }
if($d!==''&&preg_match('/^\d{4}-\d{2}-\d{2}$/',$d)){ $w[]='DATE(a.start_at)=?'; $p[]=$d; }
if(in_array($s,['booked','completed','cancelled'],true)){ $w[]='a.status=?'; $p[]=$s; }
$q=db()->prepare('SELECT a.*,c.name cname,c.phone,sv.name sname,u.username sty FROM appointments a JOIN clients c ON c.id=a.client_id JOIN services sv ON sv.id=a.service_id LEFT JOIN users u ON u.id=a.stylist_id '.($w?'WHERE '.implode(' AND ',$w):'').' ORDER BY a.start_at DESC LIMIT 200');
$q->execute($p); $rows=$q->fetchAll(); $staff=$_SESSION['role']!=='stylist'; ?>
<form class="row g-2 mb-3"><div class="col-auto"><input type="date" name="date" value="<?=e($d)?>" class="form-control"></div>
<div class="col-auto"><select name="status" class="form-select"><option value="">All status</option><?php foreach(['booked','completed','cancelled'] as $x): ?><option <?=$s===$x?'selected':''?>><?=$x?></option><?php endforeach; ?></select></div>
<div class="col-auto"><button class="btn btn-dark">Filter</button> <a class="btn btn-link" href="appointments.php">Reset</a></div>
<?php if($staff): ?><div class="col-auto ms-auto"><a class="btn btn-success" href="../auth/booking.php">+ New booking</a></div><?php endif; ?></form>
<div class="table-responsive"><table class="table table-sm table-striped align-middle">
<tr><th>#</th><th>Client</th><th>Service</th><th>Stylist</th><th>When</th><th>Status</th><th></th></tr>
<?php foreach($rows as $r): ?><tr><td><?=$r['id']?></td><td><?=e($r['cname'])?><br><small class="text-muted"><?=e($r['phone'])?></small></td>
<td><?=e($r['sname'])?><?=$r['extra_services']?'<br><small>+ '.e($r['extra_services']).'</small>':''?></td><td><?=e($r['sty']??'-')?></td><td><?=e($r['start_at'])?></td><td><?=e($r['status'])?></td>
<td class="text-nowrap"><?php if($r['status']==='booked'): ?>
<form method="POST" action="../auth/appointment_action.php" class="d-inline"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="id" value="<?=$r['id']?>">
<button name="action" value="complete" class="btn btn-sm btn-outline-success">Complete</button>
<?php if($staff): ?><a class="btn btn-sm btn-outline-primary" href="../auth/reschedule.php?id=<?=$r['id']?>">Reschedule</a>
<button name="action" value="cancel" class="btn btn-sm btn-outline-danger" onclick="return confirm('Cancel?')">Cancel</button><?php endif; ?></form><?php endif; if($staff): ?><form method="POST" action="invoices.php" class="d-inline"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="appt" value="<?=$r['id']?>"><button name="action" value="from_appt" class="btn btn-sm btn-outline-secondary">Invoice</button></form><?php endif; ?></td></tr>
<?php endforeach; if(!$rows): ?><tr><td colspan="7" class="text-center text-muted">No appointments</td></tr><?php endif; ?></table></div>
<?php page_foot();
