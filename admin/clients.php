<?php require __DIR__.'/_layout.php'; $R=['admin','receptionist'];
if($_SERVER['REQUEST_METHOD']==='POST'){ require_role($R); if(!csrf_ok()){ header('Location: clients.php'); exit; }
  $id=(int)($_POST['id']??0);
  if(($_POST['action']??'')==='delete'){ db()->prepare('DELETE FROM clients WHERE id=?')->execute([$id]); header('Location: clients.php?ok=Client+deleted'); exit; }
  $name=clean($_POST['name']??''); $phone=clean($_POST['phone']??''); $em=trim($_POST['email']??''); $em=$em===''?null:filter_var($em,FILTER_VALIDATE_EMAIL);
  $g=in_array($_POST['gender']??'',['Male','Female'],true)?$_POST['gender']:null;
  $ps=(int)($_POST['pref_stylist_id']??0)?:null; $pv=(int)($_POST['pref_service_id']??0)?:null; $n=clean($_POST['notes']??'');
  if($name===''||!preg_match('/^[0-9+\- ]{7,20}$/',$phone)||($_POST['email']!==''&&!$em)){ header('Location: clients.php?err=Check+name,+phone+and+email'.($id?"&edit=$id":'')); exit; }
  $v=[$name,$phone,$em,$g,$ps,$pv,$n];
  if($id){ $v[]=$id; db()->prepare('UPDATE clients SET name=?,phone=?,email=?,gender=?,pref_stylist_id=?,pref_service_id=?,notes=? WHERE id=?')->execute($v); }
  else db()->prepare('INSERT INTO clients(name,phone,email,gender,pref_stylist_id,pref_service_id,notes) VALUES(?,?,?,?,?,?,?)')->execute($v);
  header('Location: clients.php?ok=Saved'); exit; }
page_head('Clients',$R);
$q=clean($_GET['q']??''); $st=db()->prepare('SELECT c.*,(SELECT COUNT(*) FROM appointments a WHERE a.client_id=c.id) n FROM clients c WHERE c.name LIKE ? OR c.phone LIKE ? ORDER BY c.id DESC LIMIT 200');
$st->execute(["%$q%","%$q%"]); $rows=$st->fetchAll();
$stylists=db()->query("SELECT id,username FROM users WHERE role='stylist'")->fetchAll(); $svcs=db()->query('SELECT id,name FROM services')->fetchAll();
$ed=null; $hist=[]; if(!empty($_GET['edit'])){ $x=db()->prepare('SELECT * FROM clients WHERE id=?'); $x->execute([(int)$_GET['edit']]); $ed=$x->fetch();
  if($ed){ $h=db()->prepare('SELECT a.start_at,a.status,sv.name FROM appointments a JOIN services sv ON sv.id=a.service_id WHERE a.client_id=? ORDER BY a.start_at DESC'); $h->execute([$ed['id']]); $hist=$h->fetchAll(); } } ?>
<form class="row g-2 mb-3"><div class="col-auto"><input name="q" value="<?=e($q)?>" class="form-control" placeholder="Search name or phone"></div><div class="col-auto"><button class="btn btn-dark">Search</button> <a class="btn btn-link" href="clients.php">Reset</a></div></form>
<div class="card p-3 mb-4"><h6><?=$ed?'Edit client #'.$ed['id']:'Add client'?></h6>
<form method="POST" class="row g-2"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="id" value="<?=$ed['id']??0?>">
<div class="col-md-3"><input name="name" class="form-control" placeholder="Name" required value="<?=e($ed['name']??'')?>"></div>
<div class="col-md-2"><input name="phone" class="form-control" placeholder="Phone" required value="<?=e($ed['phone']??'')?>"></div>
<div class="col-md-3"><input name="email" type="email" class="form-control" placeholder="Email" value="<?=e($ed['email']??'')?>"></div>
<div class="col-md-2"><select name="gender" class="form-select"><option value="">Gender</option><?php foreach(['Male','Female'] as $g): ?><option <?=($ed['gender']??'')===$g?'selected':''?>><?=$g?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><select name="pref_stylist_id" class="form-select"><option value="">Preferred stylist</option><?php foreach($stylists as $s): ?><option value="<?=$s['id']?>" <?=($ed['pref_stylist_id']??0)==$s['id']?'selected':''?>><?=e($s['username'])?></option><?php endforeach; ?></select></div>
<div class="col-md-3"><select name="pref_service_id" class="form-select"><option value="">Preferred service</option><?php foreach($svcs as $s): ?><option value="<?=$s['id']?>" <?=($ed['pref_service_id']??0)==$s['id']?'selected':''?>><?=e($s['name'])?></option><?php endforeach; ?></select></div>
<div class="col-md-7"><input name="notes" class="form-control" placeholder="Notes / preferences" value="<?=e($ed['notes']??'')?>"></div>
<div class="col-md-2"><button class="btn btn-success w-100">Save</button></div></form>
<?php if($hist): ?><h6 class="mt-3">Appointment history</h6><ul class="small mb-0"><?php foreach($hist as $h): ?><li><?=e($h['start_at'])?> - <?=e($h['name'])?> (<?=e($h['status'])?>)</li><?php endforeach; ?></ul><?php endif; ?></div>
<div class="table-responsive"><table class="table table-sm table-striped align-middle"><tr><th>#</th><th>Name</th><th>Phone</th><th>Email</th><th>Visits</th><th></th></tr>
<?php foreach($rows as $r): ?><tr><td><?=$r['id']?></td><td><?=e($r['name'])?></td><td><?=e($r['phone'])?></td><td><?=e($r['email'])?></td><td><?=$r['n']?></td>
<td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="?edit=<?=$r['id']?>">Edit</a>
<form method="POST" class="d-inline" onsubmit="return confirm('Delete client and their appointments?')"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="id" value="<?=$r['id']?>"><button name="action" value="delete" class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
<?php endforeach; ?></table></div>
<?php page_foot();
