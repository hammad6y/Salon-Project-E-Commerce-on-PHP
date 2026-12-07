<?php require __DIR__.'/../includes/config.php'; require __DIR__.'/../includes/booking_lib.php';
header('Content-Type: application/json');
if(empty($_SESSION['uid'])){ echo '[]'; exit; }
$sv=svc((int)($_GET['service']??0)); echo json_encode($sv?slots((string)($_GET['date']??''),(int)$sv['duration_min'],(int)($_GET['exclude']??0)):[]);
