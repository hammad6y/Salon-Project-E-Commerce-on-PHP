<?php require __DIR__.'/_layout.php'; post_guard(['admin']);
$keys=['contact_email'=>'Contact email','contact_phone'=>'Contact phone','contact_address'=>'Address','about_text'=>'About text'];
if($_SERVER['REQUEST_METHOD']==='POST'){ foreach($keys as $k=>$l) db()->prepare('INSERT INTO site_content(k,v) VALUES(?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)')->execute([$k,clean($_POST[$k]??'')]); go('content.php','ok','Content updated'); }
page_head('Website content',['admin']); ?>
<form method="POST" style="max-width:600px"><input type="hidden" name="csrf" value="<?=csrf()?>">
<?php foreach($keys as $k=>$l): ?><label class="form-label"><?=$l?></label><?php if($k==='about_text'): ?><textarea name="<?=$k?>" rows="4" class="form-control mb-3"><?=e(content($k))?></textarea><?php else: ?><input name="<?=$k?>" class="form-control mb-3" value="<?=e(content($k))?>"><?php endif; endforeach; ?>
<button class="btn btn-success">Save</button></form><p class="text-muted small mt-3">Shown on the Contact Us page and on invoices.</p><?php page_foot();
