<?php require __DIR__.'/_layout.php'; page_head('Calendar'); ?>
<div class="mb-3 d-print-none"><a class="btn btn-sm btn-outline-dark" href="../auth/ical.php">Download .ics (iCal / Google Calendar import)</a>
<small class="text-muted ms-2">Click an event to add it to Google Calendar.</small></div><div id="cal"></div>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script>
const f=d=>d.toISOString().replace(/[-:]|\.\d{3}/g,'');
new FullCalendar.Calendar(document.getElementById('cal'),{initialView:'timeGridWeek',height:'auto',slotMinTime:'08:00:00',slotMaxTime:'21:00:00',
 headerToolbar:{left:'prev,next today',center:'title',right:'dayGridMonth,timeGridWeek,timeGridDay'},events:'events.php',
 eventClick:i=>{i.jsEvent.preventDefault(); const e=i.event; window.open('https://calendar.google.com/calendar/render?action=TEMPLATE&text='+encodeURIComponent(e.title)+'&dates='+f(e.start)+'/'+f(e.end||e.start),'_blank');}}).render();
</script><?php page_foot();
