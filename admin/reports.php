<?php require __DIR__.'/_layout.php'; page_head('Reports & Analytics',['admin']);
$from=preg_match('/^\d{4}-\d{2}-\d{2}$/',$_GET['from']??'')?$_GET['from']:date('Y-m-01'); $to=preg_match('/^\d{4}-\d{2}-\d{2}$/',$_GET['to']??'')?$_GET['to']:date('Y-m-d');
function qa($sql,$p){ $s=db()->prepare($sql); $s->execute($p); return $s->fetchAll(); }
function bar($n,$max){ $w=$max>0?round($n/$max*100):0; return '<div class="progress" style="height:14px;min-width:120px"><div class="progress-bar bg-dark" style="width:'.$w.'%"></div></div>'; }
$P=[$from.' 00:00:00',$to.' 23:59:59'];
$st=qa("SELECT status,COUNT(*) n FROM appointments WHERE start_at BETWEEN ? AND ? GROUP BY status",$P); $stat=array_column($st,'n','status');
$rev=qa("SELECT COALESCE(SUM(amount),0) t FROM payments WHERE paid_at BETWEEN ? AND ?",$P)[0]['t'];
$pop=qa("SELECT sv.name,COUNT(*) n,SUM(sv.price) r FROM appointments a JOIN services sv ON sv.id=a.service_id WHERE a.status<>'cancelled' AND a.start_at BETWEEN ? AND ? GROUP BY sv.id,sv.name ORDER BY n DESC",$P);
$hrs=qa("SELECT HOUR(start_at) h,COUNT(*) n FROM appointments WHERE status<>'cancelled' AND start_at BETWEEN ? AND ? GROUP BY h ORDER BY h",$P);
$daily=qa("SELECT DATE(paid_at) d,SUM(amount) t FROM payments WHERE paid_at BETWEEN ? AND ? GROUP BY d ORDER BY d",$P);
$perf=qa("SELECT u.username,COUNT(a.id) n,COALESCE(SUM(sv.price),0) r,COALESCE(p.commission_rate,10) cr FROM users u LEFT JOIN staff_profiles p ON p.user_id=u.id LEFT JOIN appointments a ON a.stylist_id=u.id AND a.status='completed' AND a.start_at BETWEEN ? AND ? LEFT JOIN services sv ON sv.id=a.service_id WHERE u.role='stylist' GROUP BY u.id,u.username,p.commission_rate",$P);
$use=qa("SELECT i.name,SUM(-l.change_qty) n FROM inventory_log l JOIN inventory i ON i.id=l.item_id WHERE l.change_qty<0 AND l.created_at BETWEEN ? AND ? GROUP BY i.id,i.name ORDER BY n DESC",$P);
$low=db()->query('SELECT name,qty,min_qty FROM inventory WHERE qty<=min_qty')->fetchAll();
$mp=max(array_merge([0],array_column($pop,'n'))); $mh=max(array_merge([0],array_column($hrs,'n'))); $mu=max(array_merge([0],array_column($use,'n'))); ?>
<form class="row g-2 mb-3 d-print-none"><div class="col-auto"><input type="date" name="from" value="<?=e($from)?>" class="form-control"></div><div class="col-auto"><input type="date" name="to" value="<?=e($to)?>" class="form-control"></div>
<div class="col-auto"><button class="btn btn-dark">Apply</button> <button type="button" class="btn btn-outline-dark" onclick="print()">Print</button></div></form>
<div class="row g-3 mb-4"><?php foreach(['Booked'=>$stat['booked']??0,'Completed'=>$stat['completed']??0,'Cancelled'=>$stat['cancelled']??0,'Revenue received'=>number_format($rev,2)] as $l=>$v): ?>
<div class="col-6 col-md-3"><div class="card p-3"><small class="text-muted"><?=$l?></small><h3><?=e($v)?></h3></div></div><?php endforeach; ?></div>
<div class="row g-4"><div class="col-md-6"><h6>Popular services</h6><table class="table table-sm"><?php foreach($pop as $r): ?><tr><td><?=e($r['name'])?></td><td><?=$r['n']?></td><td><?=bar($r['n'],$mp)?></td></tr><?php endforeach; ?></table></div>
<div class="col-md-6"><h6>Peak booking hours</h6><table class="table table-sm"><?php foreach($hrs as $r): ?><tr><td><?=sprintf('%02d:00',$r['h'])?></td><td><?=$r['n']?></td><td><?=bar($r['n'],$mh)?></td></tr><?php endforeach; ?></table></div>
<div class="col-md-6"><h6>Staff performance</h6><table class="table table-sm"><tr><th>Stylist</th><th>Done</th><th>Revenue</th><th>Commission</th></tr><?php foreach($perf as $r): ?><tr><td><?=e($r['username'])?></td><td><?=$r['n']?></td><td><?=number_format($r['r'],2)?></td><td><?=number_format($r['r']*$r['cr']/100,2)?></td></tr><?php endforeach; ?></table></div>
<div class="col-md-6"><h6>Daily sales</h6><table class="table table-sm"><?php foreach($daily as $r): ?><tr><td><?=e($r['d'])?></td><td><?=number_format($r['t'],2)?></td></tr><?php endforeach; ?></table></div>
<div class="col-md-6"><h6>Inventory usage (stock out)</h6><table class="table table-sm"><?php foreach($use as $r): ?><tr><td><?=e($r['name'])?></td><td><?=$r['n']?></td><td><?=bar($r['n'],$mu)?></td></tr><?php endforeach; ?></table></div>
<div class="col-md-6"><h6>Low stock now</h6><table class="table table-sm"><?php foreach($low as $r): ?><tr class="table-warning"><td><?=e($r['name'])?></td><td><?=$r['qty']?> / min <?=$r['min_qty']?></td></tr><?php endforeach; if(!$low) echo '<tr><td class="text-muted">All stock fine</td></tr>'; ?></table></div></div>
<?php page_foot();
