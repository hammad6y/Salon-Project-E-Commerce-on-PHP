<?php
require __DIR__.'/_layout.php';
post_guard(['admin']);

$allowed=['pending','confirmed','shipped','delivered','cancelled'];
if($_SERVER['REQUEST_METHOD']==='POST') {
  $id=(int)($_POST['id']??0);
  $status=$_POST['status']??'';
  if($id<1 || !in_array($status,$allowed,true)) go('customer_orders.php','err','Invalid order update');
  $st=db()->prepare('UPDATE customer_orders SET status=? WHERE id=?');
  $st->execute([$status,$id]);
  go('customer_orders.php','ok','Product order updated');
}
page_head('Product Orders',['admin']);
$orders=db()->query('SELECT * FROM customer_orders ORDER BY created_at DESC,id DESC LIMIT 300')->fetchAll();
?>
<p class="text-muted">Online store orders paid by Cash on Delivery. Update each order as it is processed.</p>
<div class="table-responsive">
<table class="table table-sm table-striped align-middle">
<thead><tr><th>Order</th><th>Customer</th><th>Contact</th><th>Delivery address</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th></th></tr></thead>
<tbody>
<?php foreach($orders as $o):
  $q=db()->prepare('SELECT product_name,qty,unit_price FROM customer_order_items WHERE order_id=? ORDER BY id');
  $q->execute([$o['id']]); $items=$q->fetchAll();
?>
<tr>
<td>#<?=$o['id']?></td>
<td><?=e($o['customer_name'])?></td>
<td><?=e($o['phone'])?><br><small><?=e($o['email'])?></small></td>
<td><?=nl2br(e($o['delivery_address']))?></td>
<td><?php foreach($items as $item): ?><?=e($item['product_name'])?> × <?=$item['qty']?> <small>(Rs. <?=number_format((float)$item['unit_price'],2)?>)</small><br><?php endforeach; ?></td>
<td>Rs. <?=number_format((float)$o['total'],2)?></td>
<td><?=e($o['payment_method'])?></td>
<td><span class="badge text-bg-secondary"><?=e($o['status'])?></span></td>
<td><?=e($o['created_at'])?></td>
<td><form method="POST" class="d-flex gap-1">
<input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="id" value="<?=$o['id']?>">
<select name="status" class="form-select form-select-sm" aria-label="Order status">
<?php foreach($allowed as $status): ?><option value="<?=$status?>" <?=$o['status']===$status?'selected':''?>><?=ucfirst($status)?></option><?php endforeach; ?>
</select><button class="btn btn-sm btn-dark">Save</button>
</form></td>
</tr>
<?php endforeach; if(!$orders): ?><tr><td colspan="10" class="text-center text-muted py-4">No product orders yet.</td></tr><?php endif; ?>
</tbody></table></div>
<?php page_foot(); ?>
