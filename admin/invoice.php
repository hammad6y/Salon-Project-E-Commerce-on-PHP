<?php require __DIR__.'/_layout.php'; post_guard(['admin','receptionist']); $id=(int)($_GET['id']??0);
$inv=db()->prepare('SELECT i.*,c.name,c.phone FROM invoices i JOIN clients c ON c.id=i.client_id WHERE i.id=?'); $inv->execute([$id]); $inv=$inv->fetch(); if(!$inv) go('invoices.php','err','Invoice not found');
if($_SERVER['REQUEST_METHOD']==='POST'){ $a=$_POST['action']??''; $self="invoice.php?id=$id";
  if($a==='add'){ $pick=$_POST['pick']??''; $qty=max(1,(int)($_POST['qty']??1)); $desc=clean($_POST['desc']??''); $price=(float)($_POST['price']??0); $item=null;
    if(preg_match('/^s:(\d+)$/',$pick,$m)){ $r=db()->prepare('SELECT name,price FROM services WHERE id=?'); $r->execute([$m[1]]); if($r=$r->fetch()){ $desc=$r['name']; $price=$r['price']; } }
    elseif(preg_match('/^p:(\d+)$/',$pick,$m)){ $r=db()->prepare('SELECT id,name,sell_price,qty FROM inventory WHERE id=?'); $r->execute([$m[1]]); if($r=$r->fetch()){
      if($r['qty']<$qty) go($self,'err','Not enough stock'); $desc=$r['name']; $price=$r['sell_price']; $item=$r['id']; stock_change((int)$r['id'],-$qty,'Sold on invoice #'.$id); } }
    if($desc===''||$price<0) go($self,'err','Enter description and price');
    db()->prepare('INSERT INTO invoice_items(invoice_id,description,item_id,qty,price) VALUES(?,?,?,?,?)')->execute([$id,$desc,$item,$qty,$price]); inv_recalc($id); go($self); }
  if($a==='del_item'){ $r=db()->prepare('SELECT * FROM invoice_items WHERE id=? AND invoice_id=?'); $r->execute([(int)$_POST['item'],$id]); if($r=$r->fetch()){
      if($r['item_id']) stock_change((int)$r['item_id'],(int)$r['qty'],'Removed from invoice #'.$id);
      db()->prepare('DELETE FROM invoice_items WHERE id=?')->execute([$r['id']]); inv_recalc($id); } go($self); }
  if($a==='pay'){ $amt=round((float)($_POST['amount']??0),2); $bal=$inv['total']-$inv['paid']; $mth=in_array($_POST['method']??'',['cash','card','online'],true)?$_POST['method']:'cash';
    if($amt<=0||$amt>$bal+0.001) go($self,'err','Invalid amount (balance '.number_format($bal,2).')');
    db()->prepare('INSERT INTO payments(invoice_id,amount,method) VALUES(?,?,?)')->execute([$id,$amt,$mth]); inv_recalc($id); go($self,'ok','Payment recorded'); } }
page_head('Invoice #'.$id,['admin','receptionist']);
$items=db()->prepare('SELECT * FROM invoice_items WHERE invoice_id=?'); $items->execute([$id]); $items=$items->fetchAll();
$pays=db()->prepare('SELECT * FROM payments WHERE invoice_id=? ORDER BY id'); $pays->execute([$id]); $pays=$pays->fetchAll();
$sv=db()->query('SELECT id,name,price FROM services WHERE is_active=1')->fetchAll(); $pr=db()->query('SELECT id,name,sell_price,qty FROM inventory WHERE sell_price>0')->fetchAll();
$inv=db()->prepare('SELECT * FROM invoices WHERE id=?'); $inv->execute([$id]); $inv=$inv->fetch();
$cl=db()->prepare('SELECT c.name,c.phone FROM clients c JOIN invoices i ON i.client_id=c.id WHERE i.id=?'); $cl->execute([$id]); $cl=$cl->fetch(); $bal=$inv['total']-$inv['paid']; ?>
<div class="card p-4"><div class="d-flex justify-content-between"><div><h5>ELEGANCE SALON</h5><small><?=e(content('contact_address'))?><br><?=e(content('contact_phone'))?></small></div>
<div class="text-end"><b>Invoice #<?=$id?></b><br><?=e($inv['created_at'])?><br>Status: <b><?=e($inv['status'])?></b></div></div><hr>
<p>Client: <b><?=e($cl['name'])?></b> (<?=e($cl['phone'])?>)</p>
<table class="table table-sm"><tr><th>Description</th><th>Qty</th><th>Price</th><th>Amount</th><th class="d-print-none"></th></tr>
<?php foreach($items as $i): ?><tr><td><?=e($i['description'])?></td><td><?=$i['qty']?></td><td><?=number_format($i['price'],2)?></td><td><?=number_format($i['qty']*$i['price'],2)?></td>
<td class="d-print-none"><form method="POST"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="item" value="<?=$i['id']?>"><button name="action" value="del_item" class="btn btn-sm btn-outline-danger">x</button></form></td></tr><?php endforeach; ?>
<tr><td colspan="3" class="text-end"><b>Total</b></td><td><b><?=number_format($inv['total'],2)?></b></td><td class="d-print-none"></td></tr>
<tr><td colspan="3" class="text-end">Paid</td><td><?=number_format($inv['paid'],2)?></td><td class="d-print-none"></td></tr>
<tr><td colspan="3" class="text-end">Balance</td><td><?=number_format($bal,2)?></td><td class="d-print-none"></td></tr></table>
<?php if($pays): ?><small>Payments: <?php foreach($pays as $p) echo e($p['paid_at'].' '.$p['method'].' '.number_format($p['amount'],2)).' | '; ?></small><?php endif; ?></div>
<div class="d-print-none mt-3">
<form method="POST" class="row g-2 mb-3"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="action" value="add">
<div class="col-md-3"><select name="pick" class="form-select"><option value="">Custom item</option><optgroup label="Services"><?php foreach($sv as $s): ?><option value="s:<?=$s['id']?>"><?=e($s['name'])?> (<?=e($s['price'])?>)</option><?php endforeach; ?></optgroup>
<optgroup label="Products"><?php foreach($pr as $p): ?><option value="p:<?=$p['id']?>"><?=e($p['name'])?> (<?=e($p['sell_price'])?>, stock <?=$p['qty']?>)</option><?php endforeach; ?></optgroup></select></div>
<div class="col-md-3"><input name="desc" class="form-control" placeholder="Custom description"></div><div class="col-md-2"><input name="price" type="number" step="0.01" min="0" class="form-control" placeholder="Custom price"></div>
<div class="col-md-2"><input name="qty" type="number" min="1" value="1" class="form-control"></div><div class="col-md-2"><button class="btn btn-dark w-100">Add item</button></div></form>
<?php if($bal>0): ?><form method="POST" class="row g-2"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="action" value="pay">
<div class="col-md-3"><input name="amount" type="number" step="0.01" min="0.01" max="<?=$bal?>" value="<?=$bal?>" class="form-control"></div>
<div class="col-md-3"><select name="method" class="form-select"><option>cash</option><option>card</option><option>online</option></select></div><div class="col-md-3"><button class="btn btn-success">Record payment</button></div></form><?php endif; ?>
<button class="btn btn-outline-dark mt-3" onclick="print()">Print receipt</button> <a class="btn btn-link mt-3" href="invoices.php">Back</a></div><?php page_foot();
