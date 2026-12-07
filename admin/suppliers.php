<?php require __DIR__.'/_layout.php'; post_guard(['admin']);
if($_SERVER['REQUEST_METHOD']==='POST'){ $id=(int)($_POST['id']??0);
  if(($_POST['action']??'')==='delete'){ db()->prepare('DELETE FROM suppliers WHERE id=?')->execute([$id]); go('suppliers.php','ok','Deleted'); }
  $n=clean($_POST['name']??''); if($n==='') go('suppliers.php','err','Name required');
  $v=[$n,clean($_POST['phone']??''),clean($_POST['email']??''),clean($_POST['address']??'')];
  if($id){ $v[]=$id; db()->prepare('UPDATE suppliers SET name=?,phone=?,email=?,address=? WHERE id=?')->execute($v); }
  else db()->prepare('INSERT INTO suppliers(name,phone,email,address) VALUES(?,?,?,?)')->execute($v);
  go('suppliers.php','ok','Saved'); }
page_head('Suppliers',['admin']); $rows=db()->query('SELECT * FROM suppliers ORDER BY name')->fetchAll();
$ed=null; if(!empty($_GET['edit'])){ $x=db()->prepare('SELECT * FROM suppliers WHERE id=?'); $x->execute([(int)$_GET['edit']]); $ed=$x->fetch(); } ?>
<form method="POST" class="row g-2 mb-4"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="id" value="<?=$ed['id']??0?>">
<div class="col-md-3"><input name="name" class="form-control" placeholder="Supplier name" required value="<?=e($ed['name']??'')?>"></div>
<div class="col-md-2"><input name="phone" class="form-control" placeholder="Phone" value="<?=e($ed['phone']??'')?>"></div>
<div class="col-md-3"><input name="email" class="form-control" placeholder="Email" value="<?=e($ed['email']??'')?>"></div>
<div class="col-md-3"><input name="address" class="form-control" placeholder="Address" value="<?=e($ed['address']??'')?>"></div>
<div class="col-md-1"><button class="btn btn-success w-100">Save</button></div></form>
<table class="table table-sm"><tr><th>Name</th><th>Phone</th><th>Email</th><th>Address</th><th></th></tr>
<?php foreach($rows as $r): ?><tr><td><?=e($r['name'])?></td><td><?=e($r['phone'])?></td><td><?=e($r['email'])?></td><td><?=e($r['address'])?></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="?edit=<?=$r['id']?>">Edit</a>
<form method="POST" class="d-inline" onsubmit="return confirm('Delete supplier?')"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="id" value="<?=$r['id']?>"><button name="action" value="delete" class="btn btn-sm btn-outline-danger">Del</button></form></td></tr><?php endforeach; ?></table><?php page_foot();
