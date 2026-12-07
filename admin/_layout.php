<?php require_once __DIR__.'/../includes/config.php'; require_once __DIR__.'/../includes/inv_lib.php';
function page_head(string $title, array $roles=['admin','receptionist','stylist']){
  require_role($roles); $r=$_SESSION['role'];
  $nav=['dashboard.php'=>['Dashboard','admin,receptionist,stylist'],'appointments.php'=>['Appointments','admin,receptionist,stylist'],'calendar.php'=>['Calendar','admin,receptionist,stylist'],
   'clients.php'=>['Clients','admin,receptionist'],'invoices.php'=>['Billing','admin,receptionist'],'inventory.php'=>['Inventory','admin'],'orders.php'=>['Orders','admin'],
   'suppliers.php'=>['Suppliers','admin'],'staff.php'=>['Staff','admin'],'reports.php'=>['Reports','admin'],'users.php'=>['Users','admin'],'content.php'=>['Content','admin'],'feedback.php'=>['Feedback','admin']]; ?>
<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title)?> - Elegance Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3 d-print-none"><span class="navbar-brand">Elegance</span>
<div class="navbar-nav me-auto flex-wrap"><?php foreach($nav as $f=>[$l,$ro]) if(in_array($r,explode(',',$ro),true)): ?><a class="nav-link" href="<?=$f?>"><?=$l?></a><?php endif; ?></div>
<span class="text-light me-3 small"><?=e($_SESSION['name'])?> (<?=e($r)?>)</span><a class="btn btn-sm btn-outline-light" href="../auth/logout.php">Logout</a></nav>
<div class="container py-4"><h4 class="mb-3"><?=e($title)?></h4>
<?php if(!empty($_GET['ok'])): ?><div class="alert alert-success"><?=e($_GET['ok'])?></div><?php endif;
      if(!empty($_GET['err'])): ?><div class="alert alert-danger"><?=e($_GET['err'])?></div><?php endif; }
function page_foot(){ echo '</div></body></html>'; }
function go($to,$k='ok',$m=''){ header("Location: $to".($m!==''?(strpos($to,'?')?'&':'?').$k.'='.urlencode($m):'')); exit; }
