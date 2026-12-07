<?php require __DIR__.'/_layout.php'; post_guard(['admin','receptionist']);
if($_SERVER['REQUEST_METHOD']==='POST'){ $a=$_POST['action']??'';
  if($a==='from_appt'){ $ap=get_appt_i((int)$_POST['appt']); if(!$ap) go('invoices.php','err','Not found');
    $x=db()->prepare('SELECT id FROM invoices WHERE appointment_id=?'); $x->execute([$ap['id']]); $id=$x->fetchColumn();
    if(!$id){ db()->prepare('INSERT INTO invoices(client_id,appointment_id) VALUES(?,?)')->execute([$ap['client_id'],$ap['id']]); $id=db()->lastInsertId();
      db()->prepare('INSERT INTO invoice_items(invoice_id,description,qty,price) VALUES(?,?,1,?)')->execute([$id,$ap['sname'],$ap['price']]); inv_recalc((int)$id); }
    header("Location: invoice.php?id=$id"); exit; }
  if($a==='new'){ $c=(int)$_POST['client_id']; if(!$c) go('invoices.php','err','Select a client');
    db()->prepare('INSERT INTO invoices(client_id) VALUES(?)')->execute([$c]); header('Location: invoice.php?id='.db()->lastInsertId()); exit; } }
function get_appt_i($id){ $s=db()->prepare('SELECT a.id,a.client_id,sv.name sname,sv.price FROM appointments a JOIN services sv ON sv.id=a.service_id WHERE a.id=?'); $s->execute([$id]); return $s->fetch(); }
page_head('Billing & Invoices',['admin','receptionist']);
$f=in_array($_GET['status']??'',['unpaid','partial','paid'],true)?$_GET['status']:'';
$q=db()->prepare('SELECT i.*,c.name FROM invoices i JOIN clients c ON c.id=i.client_id '.($f?'WHERE i.status=?':'').' ORDER BY i.id DESC LIMIT 200'); $q->execute($f?[$f]:[]); $rows=$q->fetchAll();
$cl=db()->query('SELECT id,name,phone FROM clients ORDER BY name')->fetchAll(); ?>
<div class="row g-2 mb-3"><form class="col-auto"><select name="status" class="form-select" onchange="this.form.submit()"><option value="">All</option><?php foreach(['unpaid','partial','paid'] as $s): ?><option <?=$f===$s?'selected':''?>><?=$s?></option><?php endforeach; ?></select></form>
<form method="POST" class="col-auto d-flex gap-2"><input type="hidden" name="csrf" value="<?=csrf()?>"><select name="client_id" class="form-select"><option value="">New invoice for...</option><?php foreach($cl as $c): ?><option value="<?=$c['id']?>"><?=e($c['name'].' - '.$c['phone'])?></option><?php endforeach; ?></select><button name="action" value="new" class="btn btn-success">Create</button></form></div>
<table class="table table-sm table-striped"><tr><th>#</th><th>Client</th><th>Date</th><th>Total</th><th>Paid</th><th>Status</th><th></th></tr>
<?php foreach($rows as $r): ?><tr><td><?=$r['id']?></td><td><?=e($r['name'])?></td><td><?=e($r['created_at'])?></td><td><?=number_format($r['total'],2)?></td><td><?=number_format($r['paid'],2)?></td><td><?=e($r['status'])?></td><td><a class="btn btn-sm btn-outline-primary" href="invoice.php?id=<?=$r['id']?>">Open</a></td></tr><?php endforeach; ?></table><?php page_foot();
