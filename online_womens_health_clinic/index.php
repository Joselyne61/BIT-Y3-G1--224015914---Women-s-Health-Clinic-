<?php
require_once 'config.php';
require_login();

$counts = [];
foreach (['patients','appointments','maternal_records','users'] as $table) {
    $counts[$table] = (int)$pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
}
$upcoming = $pdo->query(
 "SELECT a.appointment_date, a.type, a.status, p.full_name, u.username AS doctor
  FROM appointments a
  JOIN patients p ON p.patient_id=a.patient_id
  JOIN users u ON u.user_id=a.doctor_id
  WHERE a.appointment_date >= NOW() AND a.status='scheduled'
  ORDER BY a.appointment_date LIMIT 6"
)->fetchAll();
$page_title = 'Dashboard';
require 'header.php';
?>
<section class="welcome">
  <div><p class="eyebrow">WOMEN'S HEALTH • CARE MANAGEMENT</p><h1>Welcome, <?= e($_SESSION['username']) ?>.</h1>
  <p>Manage patients, appointments and maternal visit records in one place.</p></div>
  <a class="button" href="appointments.php?action=add">＋ New appointment</a>
</section>
<div class="cards">
  <article class="stat"><span>Patients</span><strong><?= $counts['patients'] ?></strong><small>Registered patients</small></article>
  <article class="stat"><span>Appointments</span><strong><?= $counts['appointments'] ?></strong><small>All appointments</small></article>
  <article class="stat"><span>Maternal records</span><strong><?= $counts['maternal_records'] ?></strong><small>Visit records</small></article>
  <article class="stat"><span>System users</span><strong><?= $counts['users'] ?></strong><small>Doctors and staff</small></article>
</div>
<section class="panel">
 <div class="panel-heading"><div><p class="eyebrow">SCHEDULE</p><h2>Upcoming appointments</h2></div><a href="appointments.php">View all →</a></div>
 <?php if (!$upcoming): ?><p class="empty">No upcoming appointments yet.</p><?php else: ?>
 <div class="table-wrap"><table><thead><tr><th>Patient</th><th>Date & time</th><th>Appointment</th><th>Doctor</th><th>Status</th></tr></thead><tbody>
 <?php foreach ($upcoming as $row): ?><tr><td><?= e($row['full_name']) ?></td><td><?= e(date('d M Y, H:i', strtotime($row['appointment_date']))) ?></td><td><?= e($row['type']) ?></td><td><?= e($row['doctor']) ?></td><td><span class="badge"><?= e($row['status']) ?></span></td></tr><?php endforeach; ?>
 </tbody></table></div><?php endif; ?>
</section>
<?php require 'footer.php'; ?>
