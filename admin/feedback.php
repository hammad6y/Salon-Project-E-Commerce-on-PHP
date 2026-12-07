<?php require __DIR__.'/_layout.php';
if($_SERVER['REQUEST_METHOD']==='POST'&&csrf_ok()){ require_role(['admin']); db()->prepare('DELETE FROM feedback WHERE id=?')->execute([(int)$_POST['id']]); header('Location: feedback.php?ok=Deleted'); exit; }
page_head('Feedback & enquiries',['admin']); $rows=db()->query('SELECT * FROM feedback ORDER BY id DESC LIMIT 200')->fetchAll(); ?>
<div class="table-responsive"><table class="table table-sm table-striped"><tr><th>Date</th><th>From</th><th>Topic</th><th>Message</th><th></th></tr>
<?php foreach($rows as $r): ?><tr><td><?=e($r['created_at'])?></td><td><?=e($r['name'])?><br><small><?=e($r['email'])?> <?=e($r['phone'])?></small></td><td><?=e($r['topic'])?></td><td><?=nl2br(e($r['message']))?></td>
<td><form method="POST"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>
<?php endforeach; ?></table></div><?php page_foot();
