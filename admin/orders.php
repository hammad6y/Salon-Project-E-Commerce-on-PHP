<?php require __DIR__.'/_layout.php'; post_guard(['admin']);
if($_SERVER['REQUEST_METHOD']==='POST'){ $a=$_POST['action']??''; $id=(int)($_POST['id']??0);
  if($a==='generate'){ foreach(db()->query('SELECT id FROM inventory WHERE qty<=min_qty')->fetchAll(PDO::FETCH_COLUMN) as $i) check_low((int)$i); go('orders.php','ok','Purchase orders generated for low stock'); }
  $o=db()->prepare("SELECT * FROM purchase_orders WHERE id=? AND status='pending'"); $o->execute([$id]); $o=$o->fetch();
  if($o&&$a==='receive'){ stock_change((int)$o['item_id'],(int)$o['qty'],'Purchase order #'.$id); db()->prepare("UPDATE purchase_orders SET status='received' WHERE id=?")->execute([$id]); go('orders.php','ok','Stock received'); }
  if($o&&$a==='delete'){ db()->prepare('DELETE FROM purchase_orders WHERE id=?')->execute([$id]); go('orders.php','ok','Deleted'); }
  go('orders.php'); }
page_head('Purchase Orders',['admin']);
$rows=db()->query('SELECT p.*,i.name iname,s.name sname,s.phone sphone FROM purchase_orders p JOIN inventory i ON i.id=p.item_id LEFT JOIN suppliers s ON s.id=p.supplier_id ORDER BY p.status,p.id DESC')->fetchAll(); ?>
<form method="POST" class="mb-3"><input type="hidden" name="csrf" value="<?=csrf()?>"><button name="action" value="generate" class="btn btn-warning">Generate orders for low stock</button>
<span class="text-muted small ms-2">Orders are also created automatically when an item falls to its minimum level.</span></form>
<table class="table table-sm align-middle"><tr><th>#</th><th>Item</th><th>Qty</th><th>Cost each</th><th>Total</th><th>Supplier</th><th>Status</th><th>Date</th><th></th></tr>
<?php foreach($rows as $r): ?><tr><td><?=$r['id']?></td><td><?=e($r['iname'])?></td><td><?=$r['qty']?></td><td><?=e($r['unit_cost'])?></td><td><?=e($r['qty']*$r['unit_cost'])?></td><td><?=e($r['sname'])?> <small><?=e($r['sphone'])?></small></td><td><?=e($r['status'])?></td><td><?=e($r['created_at'])?></td>
<td><?php if($r['status']==='pending'): ?><form method="POST" class="d-inline"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="id" value="<?=$r['id']?>"><button name="action" value="receive" class="btn btn-sm btn-outline-success">Receive</button> <button name="action" value="delete" class="btn btn-sm btn-outline-danger">Del</button></form><?php endif; ?></td></tr>
<?php endforeach; ?></table><button class="btn btn-outline-dark d-print-none" onclick="print()">Print</button><?php page_foot();
