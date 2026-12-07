<?php require __DIR__.'/_layout.php'; post_guard(['admin']);
if($_SERVER['REQUEST_METHOD']==='POST'){ $a=$_POST['action']??'';
  if($a==='profile'){ $u=(int)$_POST['user_id']; $cr=min(100,max(0,(float)$_POST['commission_rate']));
    db()->prepare('INSERT INTO staff_profiles(user_id,full_name,phone,commission_rate) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE full_name=VALUES(full_name),phone=VALUES(phone),commission_rate=VALUES(commission_rate)')
      ->execute([$u,clean($_POST['full_name']??''),clean($_POST['phone']??''),$cr]); go('staff.php','ok','Profile saved'); }
  if($a==='shift'){ $d=$_POST['shift_date']??''; $s=$_POST['start_time']??''; $en=$_POST['end_time']??'';
    if(!valid_date_s($d)||!preg_match('/^\d{2}:\d{2}$/',$s)||!preg_match('/^\d{2}:\d{2}$/',$en)||$en<=$s) go('staff.php','err','Check shift date/time');
    db()->prepare('INSERT INTO shifts(user_id,shift_date,start_time,end_time,task) VALUES(?,?,?,?,?)')->execute([(int)$_POST['user_id'],$d,$s,$en,clean($_POST['task']??'')]); go('staff.php','ok','Shift added'); }
  if($a==='del_shift'){ db()->prepare('DELETE FROM shifts WHERE id=?')->execute([(int)$_POST['id']]); go('staff.php','ok','Shift removed'); } }
function valid_date_s($d){ $x=DateTime::createFromFormat('Y-m-d',$d); return $x&&$x->format('Y-m-d')===$d; }
page_head('Staff',['admin']);
$staff=db()->query("SELECT u.id,u.username,u.role,p.full_name,p.phone,COALESCE(p.commission_rate,10) cr FROM users u LEFT JOIN staff_profiles p ON p.user_id=u.id WHERE u.role IN('stylist','receptionist') ORDER BY u.role,u.username")->fetchAll();
$m=preg_match('/^\d{4}-\d{2}$/',$_GET['month']??'')?$_GET['month']:date('Y-m');
$cm=db()->prepare("SELECT u.username,COALESCE(p.commission_rate,10) cr,COUNT(a.id) n,COALESCE(SUM(sv.price),0) rev FROM users u LEFT JOIN staff_profiles p ON p.user_id=u.id
 LEFT JOIN appointments a ON a.stylist_id=u.id AND a.status='completed' AND DATE_FORMAT(a.start_at,'%Y-%m')=? LEFT JOIN services sv ON sv.id=a.service_id WHERE u.role='stylist' GROUP BY u.id,u.username,p.commission_rate");
$cm->execute([$m]); $com=$cm->fetchAll();
$sh=db()->query("SELECT s.*,u.username FROM shifts s JOIN users u ON u.id=s.user_id WHERE s.shift_date>=CURDATE() ORDER BY s.shift_date,s.start_time LIMIT 100")->fetchAll(); ?>
<h6>Staff profiles</h6><table class="table table-sm align-middle"><tr><th>User</th><th>Role</th><th>Full name</th><th>Phone</th><th>Commission %</th><th></th></tr>
<?php foreach($staff as $s): ?><tr><td><form id="pf<?=$s['id']?>" method="POST"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="action" value="profile"><input type="hidden" name="user_id" value="<?=$s['id']?>"></form><?=e($s['username'])?></td><td><?=e($s['role'])?></td><td><input form="pf<?=$s['id']?>" name="full_name" class="form-control form-control-sm" value="<?=e($s['full_name'])?>"></td><td><input form="pf<?=$s['id']?>" name="phone" class="form-control form-control-sm" value="<?=e($s['phone'])?>"></td>
<td><input form="pf<?=$s['id']?>" name="commission_rate" type="number" step="0.5" min="0" max="100" class="form-control form-control-sm" style="width:90px" value="<?=e($s['cr'])?>"></td><td><button form="pf<?=$s['id']?>" class="btn btn-sm btn-success">Save</button></td></tr><?php endforeach; ?></table>
<h6 class="mt-4">Assign shift / task</h6><form method="POST" class="row g-2 mb-3"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="action" value="shift">
<div class="col-md-2"><select name="user_id" class="form-select"><?php foreach($staff as $s): ?><option value="<?=$s['id']?>"><?=e($s['username'])?></option><?php endforeach; ?></select></div>
<div class="col-md-2"><input type="date" name="shift_date" class="form-control" required></div><div class="col-md-2"><input type="time" name="start_time" class="form-control" required></div><div class="col-md-2"><input type="time" name="end_time" class="form-control" required></div>
<div class="col-md-3"><input name="task" class="form-control" placeholder="Task / service (optional)"></div><div class="col-md-1"><button class="btn btn-dark w-100">Add</button></div></form>
<table class="table table-sm"><tr><th>Date</th><th>Staff</th><th>Time</th><th>Task</th><th></th></tr>
<?php foreach($sh as $s): ?><tr><td><?=e($s['shift_date'])?></td><td><?=e($s['username'])?></td><td><?=e(substr($s['start_time'],0,5).' - '.substr($s['end_time'],0,5))?></td><td><?=e($s['task'])?></td>
<td><form method="POST"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="id" value="<?=$s['id']?>"><button name="action" value="del_shift" class="btn btn-sm btn-outline-danger">Del</button></form></td></tr><?php endforeach; ?></table>
<h6 class="mt-4">Commission</h6><form class="mb-2"><input type="month" name="month" value="<?=e($m)?>" onchange="this.form.submit()" class="form-control" style="width:180px"></form>
<table class="table table-sm"><tr><th>Stylist</th><th>Completed services</th><th>Revenue</th><th>Rate</th><th>Commission</th></tr>
<?php foreach($com as $c): ?><tr><td><?=e($c['username'])?></td><td><?=$c['n']?></td><td><?=number_format($c['rev'],2)?></td><td><?=e($c['cr'])?>%</td><td><b><?=number_format($c['rev']*$c['cr']/100,2)?></b></td></tr><?php endforeach; ?></table><?php page_foot();
