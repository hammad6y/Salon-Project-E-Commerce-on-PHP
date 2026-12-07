<?php require __DIR__.'/_layout.php'; post_guard(['admin']);
if($_SERVER['REQUEST_METHOD']==='POST'){ $a=$_POST['action']??''; $id=(int)($_POST['id']??0);
  if($a==='delete'){ db()->prepare('DELETE FROM inventory WHERE id=?')->execute([$id]); go('inventory.php','ok','Item deleted'); }
  if($a==='adjust'){ $d=(int)($_POST['delta']??0); if($d) stock_change($id,$d,clean($_POST['reason']??'')?:'Manual adjustment'); go('inventory.php','ok','Stock updated'); }
  if($a==='save'){ $n=clean($_POST['name']??''); if($n==='') go('inventory.php','err','Name required');
    $v=[$n,clean($_POST['category']??''),max(0,(int)$_POST['qty']),max(0,(int)$_POST['min_qty']),max(0,(float)$_POST['unit_cost']),max(0,(float)$_POST['sell_price']),(int)($_POST['supplier_id']??0)?:null];
    if($id){ $v[]=$id; db()->prepare('UPDATE inventory SET name=?,category=?,qty=?,min_qty=?,unit_cost=?,sell_price=?,supplier_id=? WHERE id=?')->execute($v); check_low($id); }
    else { db()->prepare('INSERT INTO inventory(name,category,qty,min_qty,unit_cost,sell_price,supplier_id) VALUES(?,?,?,?,?,?,?)')->execute($v); check_low((int)db()->lastInsertId()); }
    go('inventory.php','ok','Saved'); } }
page_head('Inventory',['admin']);
$sup=db()->query('SELECT id,name FROM suppliers')->fetchAll();
$rows=db()->query('SELECT i.*,s.name sname FROM inventory i LEFT JOIN suppliers s ON s.id=i.supplier_id ORDER BY (i.qty<=i.min_qty) DESC,i.name')->fetchAll();
$ed=null; if(!empty($_GET['edit'])){ $x=db()->prepare('SELECT * FROM inventory WHERE id=?'); $x->execute([(int)$_GET['edit']]); $ed=$x->fetch(); } ?>
<div class="card p-3 mb-4"><h6><?=$ed?'Edit item':'Add item'?></h6><form method="POST" class="row g-2"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?=$ed['id']??0?>">
<div class="col-md-3"><input name="name" class="form-control" placeholder="Item name" required value="<?=e($ed['name']??'')?>"></div>
<div class="col-md-2"><input name="category" class="form-control" placeholder="Category" value="<?=e($ed['category']??'')?>"></div>
<div class="col-md-1"><input name="qty" type="number" min="0" class="form-control" placeholder="Qty" value="<?=e($ed['qty']??0)?>"></div>
<div class="col-md-1"><input name="min_qty" type="number" min="0" class="form-control" placeholder="Min" title="Low-stock level" value="<?=e($ed['min_qty']??5)?>"></div>
<div class="col-md-1"><input name="unit_cost" type="number" step="0.01" min="0" class="form-control" placeholder="Cost" value="<?=e($ed['unit_cost']??0)?>"></div>
<div class="col-md-1"><input name="sell_price" type="number" step="0.01" min="0" class="form-control" placeholder="Sell" title="Sell price (0 = not for sale)" value="<?=e($ed['sell_price']??0)?>"></div>
<div class="col-md-2"><select name="supplier_id" class="form-select"><option value="">Supplier</option><?php foreach($sup as $s): ?><option value="<?=$s['id']?>" <?=($ed['supplier_id']??0)==$s['id']?'selected':''?>><?=e($s['name'])?></option><?php endforeach; ?></select></div>
<div class="col-md-1"><button class="btn btn-success w-100">Save</button></div></form></div>
<div class="table-responsive"><table class="table table-sm align-middle"><tr><th>Item</th><th>Category</th><th>Qty</th><th>Min</th><th>Cost</th><th>Sell</th><th>Supplier</th><th>Adjust stock</th><th></th></tr>
<?php foreach($rows as $r): $low=$r['qty']<=$r['min_qty']; ?><tr class="<?=$low?'table-warning':''?>"><td><?=e($r['name'])?> <?=$low?'<span class="badge bg-danger">LOW</span>':''?></td><td><?=e($r['category'])?></td><td><?=$r['qty']?></td><td><?=$r['min_qty']?></td><td><?=e($r['unit_cost'])?></td><td><?=e($r['sell_price'])?></td><td><?=e($r['sname'])?></td>
<td><form method="POST" class="d-flex gap-1"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="action" value="adjust"><input type="hidden" name="id" value="<?=$r['id']?>"><input name="delta" type="number" class="form-control form-control-sm" style="width:80px" placeholder="+/-" required><input name="reason" class="form-control form-control-sm" placeholder="Reason"><button class="btn btn-sm btn-outline-dark">Go</button></form></td>
<td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="?edit=<?=$r['id']?>">Edit</a>
<form method="POST" class="d-inline" onsubmit="return confirm('Delete item?')"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="id" value="<?=$r['id']?>"><button name="action" value="delete" class="btn btn-sm btn-outline-danger">Del</button></form></td></tr>
<?php endforeach; ?></table></div><?php page_foot();
