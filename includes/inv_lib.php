<?php
function content(string $k,string $d=''){ static $c=null;
  if($c===null){ try{ $c=db()->query('SELECT k,v FROM site_content')->fetchAll(PDO::FETCH_KEY_PAIR); }catch(Throwable $x){ $c=[]; } }
  return $c[$k]??$d; }
function check_low(int $item){ // auto purchase order when stock <= minimum
  $s=db()->prepare('SELECT * FROM inventory WHERE id=?'); $s->execute([$item]); $i=$s->fetch();
  if(!$i||(int)$i['qty']>(int)$i['min_qty']) return;
  $x=db()->prepare("SELECT 1 FROM purchase_orders WHERE item_id=? AND status='pending'"); $x->execute([$item]); if($x->fetch()) return;
  db()->prepare('INSERT INTO purchase_orders(item_id,supplier_id,qty,unit_cost) VALUES(?,?,?,?)')
     ->execute([$item,$i['supplier_id'],max(1,$i['min_qty']*2-$i['qty']),$i['unit_cost']]); }
function stock_change(int $item,int $delta,string $reason){
  db()->prepare('UPDATE inventory SET qty=GREATEST(0,qty+?) WHERE id=?')->execute([$delta,$item]);
  db()->prepare('INSERT INTO inventory_log(item_id,change_qty,reason) VALUES(?,?,?)')->execute([$item,$delta,$reason]);
  if($delta<0) check_low($item); }
function inv_recalc(int $id){
  $t=db()->prepare('SELECT COALESCE(SUM(qty*price),0) FROM invoice_items WHERE invoice_id=?'); $t->execute([$id]); $t=$t->fetchColumn();
  $p=db()->prepare('SELECT COALESCE(SUM(amount),0) FROM payments WHERE invoice_id=?'); $p->execute([$id]); $p=$p->fetchColumn();
  $st=($t>0&&$p>=$t)?'paid':($p>0?'partial':'unpaid');
  db()->prepare('UPDATE invoices SET total=?,paid=?,status=? WHERE id=?')->execute([$t,$p,$st,$id]); }
function post_guard(array $roles){ require_role($roles);
  if($_SERVER['REQUEST_METHOD']==='POST'&&!csrf_ok()){ header('Location: '.basename($_SERVER['PHP_SELF'])); exit; } }
