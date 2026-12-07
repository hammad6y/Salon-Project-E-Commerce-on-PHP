<?php require __DIR__.'/_layout.php'; post_guard(['admin']);
if($_SERVER['REQUEST_METHOD']==='POST'){ $a=$_POST['action']??''; $id=(int)($_POST['id']??0); $me=(int)$_SESSION['uid'];
  if($a==='add'){ $u=clean($_POST['username']??''); $em=filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL); $pw=$_POST['password']??''; $ro=$_POST['role']??'';
    if(!preg_match('/^[A-Za-z0-9_]{3,30}$/',$u)||!$em||strlen($pw)<8||!in_array($ro,['admin','receptionist','stylist','customer'],true)) go('users.php','err','Check username, email, password (8+ chars) and role');
    $c=db()->prepare('SELECT 1 FROM users WHERE username=? OR email=?'); $c->execute([$u,$em]); if($c->fetch()) go('users.php','err','Username or email already used');
    db()->prepare('INSERT INTO users(username,email,password,role) VALUES(?,?,?,?)')->execute([$u,$em,password_hash($pw,PASSWORD_DEFAULT),$ro]);
    if(in_array($ro,['stylist','receptionist'],true)) db()->prepare('INSERT IGNORE INTO staff_profiles(user_id,full_name,phone) VALUES(?,?,?)')->execute([db()->lastInsertId(),$u,'']);
    go('users.php','ok','User created'); }
  if($id===$me&&in_array($a,['toggle','delete'],true)) go('users.php','err','You cannot do that to your own account');
  if(in_array($a,['toggle','delete','role'],true)) {
    $target=db()->prepare('SELECT role,is_active FROM users WHERE id=?'); $target->execute([$id]); $target=$target->fetch();
    $removesAdmin=$target && $target['role']==='admin' && (
      $a==='delete' || ($a==='toggle' && (int)$target['is_active']===1) || ($a==='role' && ($_POST['role']??'')!=='admin')
    );
    if($removesAdmin && (int)db()->query("SELECT COUNT(*) FROM users WHERE role='admin' AND is_active=1")->fetchColumn()<=1) {
      go('users.php','err','At least one active administrator must remain.');
    }
  }
  if($a==='toggle') db()->prepare('UPDATE users SET is_active=1-is_active WHERE id=?')->execute([$id]);
  if($a==='delete') db()->prepare('DELETE FROM users WHERE id=?')->execute([$id]);
  if($a==='reset'){ $pw=$_POST['password']??''; if(strlen($pw)<8) go('users.php','err','Password needs 8+ characters'); db()->prepare('UPDATE users SET password=? WHERE id=?')->execute([password_hash($pw,PASSWORD_DEFAULT),$id]); }
  if($a==='role'&&$id!==$me&&in_array($_POST['role']??'',['admin','receptionist','stylist','customer'],true)) db()->prepare('UPDATE users SET role=? WHERE id=?')->execute([$_POST['role'],$id]);
  go('users.php','ok','Updated'); }
page_head('User accounts',['admin']); $rows=db()->query('SELECT * FROM users ORDER BY role,username')->fetchAll(); $roles=['admin','receptionist','stylist','customer']; ?>
<form method="POST" class="row g-2 mb-4"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="action" value="add">
<div class="col-md-2"><input name="username" class="form-control" placeholder="Username" required></div><div class="col-md-3"><input name="email" type="email" class="form-control" placeholder="Email" required></div>
<div class="col-md-3"><input name="password" type="password" class="form-control" placeholder="Password (8+)" required></div>
<div class="col-md-2"><select name="role" class="form-select"><?php foreach($roles as $r): ?><option><?=$r?></option><?php endforeach; ?></select></div><div class="col-md-2"><button class="btn btn-success w-100">Add user</button></div></form>
<div class="table-responsive"><table class="table table-sm align-middle"><tr><th>User</th><th>Email</th><th>Role</th><th>Active</th><th>Reset password</th><th></th></tr>
<?php foreach($rows as $r): ?><tr><td><?=e($r['username'])?></td><td><?=e($r['email'])?></td>
<td><form method="POST" class="d-flex gap-1"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="id" value="<?=$r['id']?>"><input type="hidden" name="action" value="role"><select name="role" class="form-select form-select-sm" onchange="this.form.submit()"><?php foreach($roles as $x): ?><option <?=$r['role']===$x?'selected':''?>><?=$x?></option><?php endforeach; ?></select></form></td>
<td><?=$r['is_active']?'Yes':'<b class="text-danger">No</b>'?></td>
<td><form method="POST" class="d-flex gap-1"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="id" value="<?=$r['id']?>"><input type="hidden" name="action" value="reset"><input name="password" type="password" class="form-control form-control-sm" placeholder="New password" required><button class="btn btn-sm btn-outline-dark">Set</button></form></td>
<td class="text-nowrap"><form method="POST" class="d-inline"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="id" value="<?=$r['id']?>"><button name="action" value="toggle" class="btn btn-sm btn-outline-warning">Enable/Disable</button>
<button name="action" value="delete" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete user?')">Del</button></form></td></tr><?php endforeach; ?></table></div><?php page_foot();
