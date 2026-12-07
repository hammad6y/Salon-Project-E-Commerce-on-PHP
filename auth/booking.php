<?php require __DIR__."/../includes/config.php"; require __DIR__."/../includes/booking_lib.php";
require_role(["customer","admin","receptionist"]);
$staff=$_SESSION["role"]!=="customer"; $me=null;
if(!$staff){ $q=db()->prepare("SELECT * FROM clients WHERE user_id=?"); $q->execute([$_SESSION["uid"]]); $me=$q->fetch(); }
$services=db()->query("SELECT id,name FROM services WHERE is_active=1 ORDER BY id")->fetchAll();
$sql="SELECT a.*,c.name cname,sv.name sname,u.username sty FROM appointments a JOIN clients c ON c.id=a.client_id JOIN services sv ON sv.id=a.service_id LEFT JOIN users u ON u.id=a.stylist_id ".($staff?"":"WHERE c.user_id=? ")."ORDER BY a.start_at DESC LIMIT 20";
$q=db()->prepare($sql); $q->execute($staff?[]:[$_SESSION["uid"]]); $mine=$q->fetchAll(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> ELEGANCE BEAUTY SALON| Booking Form</title>
    <link rel="stylesheet" href="booking.css">
</head>

<body>

    <div class="main-container">

        <!-- Salon Header -->
        <header class="header">
            <div class="logo">E</div>
            <div>
                <h1>ELEGANCE BEAUTY SALON</h1>
                <p>MEN'S & WOMEN'S BEAUTY STUDIO</p>
            </div>
        </header>

        <!-- Registration Form -->
        <section class="form-section">

            <h2>Customer Booking Form</h2>
            <p class="subtitle">Register your customer appointment below</p>

            <?php if(!empty($_GET["ok"])): ?><p style="color:#54845b;font-weight:600"><?=e($_GET["ok"])?></p><?php endif; if(!empty($_GET["err"])): ?><p style="color:#bd5555;font-weight:600"><?=e($_GET["err"])?></p><?php endif; ?>
            <form id="salonForm" action="booking_process.php" method="POST"><input type="hidden" name="csrf" value="<?=csrf()?>">

                <div class="form-grid">

                    <!-- Customer Name -->
                    <div class="input-group">
                        <label for="customerName">Customer Name</label>
                        <input type="text" id="customerName" name="name" value="<?=e($me["name"]??"")?>" placeholder="Enter customer name" required>
                    </div>

                    <!-- Phone Number -->
                    <div class="input-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="<?=e($me["phone"]??"")?>" placeholder="+92 XXXXXXXXXXX" required>
                    </div>

                    <!-- Gender -->
                    <div class="input-group full-width">
                        <label>Gender</label>

                        <div class="radio-group">
                            <label>
                                <input type="radio" name="gender" value="Male" required> Male
                            </label>

                            <label>
                                <input type="radio" name="gender" value="Female"> Female
                            </label>
                        </div>
                    </div>

                    <!-- Services Checkboxes -->
                    <div class="input-group full-width">
                        <label>Select Services</label>

                        <div class="checkbox-group">

                            <label>
                                <input type="checkbox" name="extra[]" value="Haircut"> Haircut
                            </label>

                            <label>
                                <input type="checkbox" name="extra[]" value="Hair Styling"> Hair Styling
                            </label>

                            <label>
                                <input type="checkbox" name="extra[]" value="Facial"> Facial
                            </label>

                            <label>
                                <input type="checkbox" name="extra[]" value="Makeup"> Makeup
                            </label>

                            <label>
                                <input type="checkbox" name="extra[]" value="Manicure"> Manicure
                            </label>

                            <label>
                                <input type="checkbox" name="extra[]" value="Pedicure"> Pedicure
                            </label>

                        </div>
                    </div>

                    <!-- Combo Box -->
                    <div class="input-group">
                        <label for="service">Choose Main Service</label>

                        <select id="service" name="service_id" required><option value="">Select a service</option><?php foreach($services as $v): ?><option value="<?=$v["id"]?>"><?=e($v["name"])?></option><?php endforeach; ?></select>
                    </div>

                    <!-- Appointment Date -->
                    <div class="input-group">
                        <label for="date">Appointment Date &amp; Available Time</label>

                        <input type="date" id="date" name="date" min="<?=date("Y-m-d")?>" required><select id="slot" name="time" required><option value="">Pick date &amp; service first</option></select>
                    </div>

                    <!-- Additional Notes -->
                    <div class="input-group full-width">
                        <label for="notes">Additional Notes</label>

                        <textarea id="notes" name="notes" placeholder="Enter additional customer details..." rows="4"></textarea>
                    </div>

                </div>

                <!-- Buttons -->
                <div class="button-group">

                    <button type="submit" class="register-btn">
                        Book Appointment
                    </button>

                    <button type="reset" class="clear-btn">
                        Clear Form
                    </button>

                </div>

            </form>


            <h3 style="margin-top:30px">Appointments</h3>
            <div style="overflow-x:auto"><table style="width:100%;border-collapse:collapse;font-size:14px">
            <tr><?php foreach(["#","Client","Service","Stylist","Date & time","Status",""] as $h): ?><th style="text-align:left;padding:6px;border-bottom:1px solid #ccc"><?=$h?></th><?php endforeach; ?></tr>
            <?php foreach($mine as $r): ?><tr>
              <td style="padding:6px"><?=$r["id"]?></td><td><?=e($r["cname"])?></td><td><?=e($r["sname"])?></td><td><?=e($r["sty"]??"-")?></td>
              <td><?=e($r["start_at"])?></td><td><?=e($r["status"])?></td>
              <td><?php if($r["status"]==="booked"): ?><a href="reschedule.php?id=<?=$r["id"]?>">Reschedule</a>
                <form method="POST" action="appointment_action.php" style="display:inline" onsubmit="return confirm('Cancel this appointment?')">
                <input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="back" value="booking"><input type="hidden" name="action" value="cancel"><input type="hidden" name="id" value="<?=$r["id"]?>">
                <button type="submit" style="border:0;background:none;color:#bd5555;cursor:pointer">Cancel</button></form><?php endif; ?></td></tr>
            <?php endforeach; if(!$mine): ?><tr><td colspan="7" style="padding:10px">No appointments yet.</td></tr><?php endif; ?></table></div>
            <p><?php if($staff): ?><a href="../admin/dashboard.php">Admin dashboard</a> | <?php endif; ?><a href="ical.php">Download calendar (.ics)</a> | <a href="logout.php">Logout</a> | <a href="../index.php">Home</a></p>
            <footer>
                © 2026 ELEGANCE BEAUTY SALON | All Rights Reserved
            </footer>

    </div>

    <script>
        const dEl=document.getElementById("date"),sEl=document.getElementById("service"),slEl=document.getElementById("slot");
        function loadSlots(){ if(!dEl.value||!sEl.value) return;
          fetch("slots.php?date="+dEl.value+"&service="+sEl.value).then(r=>r.json()).then(a=>{
            slEl.innerHTML=a.length?a.map(t=>"<option>"+t+"</option>").join(""):"<option value=''>No slots available</option>"; }); }
        dEl.onchange=sEl.onchange=loadSlots;
    </script>
</body>
</html>