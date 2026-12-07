<?php require __DIR__.'/../includes/config.php'; require __DIR__.'/../includes/booking_lib.php';
require_role(['customer','admin','receptionist']);
$a=get_appt((int)($_GET['id']??0)); if(!$a||$a['status']!=='booked'||!can_touch($a,'reschedule')){ header('Location: booking.php'); exit; }
$back=in_array($_SESSION['role'],['admin','receptionist'],true)?'admin':'booking'; ?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>Reschedule</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container py-5" style="max-width:480px"><h4>Reschedule appointment #<?=$a['id']?></h4>
<p class="text-muted">Current: <?=e($a['start_at'])?></p>
<form method="POST" action="appointment_action.php"><input type="hidden" name="csrf" value="<?=csrf()?>">
<input type="hidden" name="action" value="reschedule"><input type="hidden" name="id" value="<?=$a['id']?>"><input type="hidden" name="back" value="<?=$back?>">
<label class="form-label">New date</label><input type="date" id="date" name="date" class="form-control mb-3" min="<?=date('Y-m-d')?>" required>
<label class="form-label">Available time</label><select id="slot" name="time" class="form-select mb-3" required><option value="">Pick a date first</option></select>
<button class="btn btn-dark">Save</button> <a class="btn btn-link" href="<?=$back==='admin'?'../admin/appointments.php':'booking.php'?>">Back</a></form>
<script>const SERVICE=<?=(int)$a['service_id']?>,EXCL=<?=(int)$a['id']?>;
document.getElementById('date').onchange=()=>fetch('slots.php?service='+SERVICE+'&exclude='+EXCL+'&date='+document.getElementById('date').value).then(r=>r.json()).then(a=>{document.getElementById('slot').innerHTML=a.length?a.map(t=>'<option>'+t+'</option>').join(''):'<option value="">No slots</option>'});</script>
</body></html>
