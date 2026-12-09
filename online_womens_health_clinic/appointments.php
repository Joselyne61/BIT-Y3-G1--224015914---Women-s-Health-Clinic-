<?php
require_once 'config.php'; require_login(); verify_csrf();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $patient=(int)($_POST['patient_id']??0); $doctor=(int)($_POST['doctor_id']??0);
  $date=$_POST['appointment_date']??''; $type=trim($_POST['type']??'');
  if(!$patient||!$doctor||!$date||!$type) $error='Please complete all required fields.';
  else {
    $stmt=$pdo->prepare('INSERT INTO appointments(patient_id,doctor_id,appointment_date,type) VALUES(?,?,?,?)');
    $stmt->execute([$patient,$doctor,str_replace('T',' ',$date).':00',$type]);
    header('Location: appointments.php?added=1');exit;
  }
}
if(isset($_GET['status'],$_GET['id']) && in_array($_GET['status'],['completed','cancelled','scheduled'],true)){
  $stmt=$pdo->prepare('UPDATE appointments SET status=? WHERE appointment_id=?');
  $stmt->execute([$_GET['status'],(int)$_GET['id']]); header('Location: appointments.php');exit;
}
$patients=$pdo->query('SELECT patient_id,full_name FROM patients ORDER BY full_name')->fetchAll();
$doctors=$pdo->query("SELECT user_id,username FROM users WHERE role IN ('doctor','admin') ORDER BY username")->fetchAll();
$rows=$pdo->query('SELECT a.*,p.full_name,u.username AS doctor FROM appointments a JOIN patients p ON p.patient_id=a.patient_id JOIN users u ON u.user_id=a.doctor_id ORDER BY a.appointment_date DESC')->fetchAll();
$page_title='Appointments';require 'header.php';
?>
<div class="page-heading"><div><p class="eyebrow">VISIT SCHEDULING</p><h1>Appointments</h1><p class="muted">Schedule and track clinic visits.</p></div></div>
<?php if(isset($_GET['added'])):?><div class="success">Appointment created.</div><?php endif;?><?php if($error):?><div class="alert"><?=e($error)?></div><?php endif;?>
<section class="panel"><h2>Book an appointment</h2><?php if(!$patients):?><p class="empty">Add a patient before booking an appointment.</p><?php else:?>
<form method="post" class="form-grid"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Patient<select name="patient_id" required><option value="">Choose patient</option><?php foreach($patients as $p):?><option value="<?=$p['patient_id']?>"><?=e($p['full_name'])?></option><?php endforeach;?></select></label><label>Doctor<select name="doctor_id" required><option value="">Choose doctor</option><?php foreach($doctors as $d):?><option value="<?=$d['user_id']?>"><?=e($d['username'])?></option><?php endforeach;?></select></label><label>Date and time<input type="datetime-local" name="appointment_date" required></label><label>Appointment type<input name="type" placeholder="e.g. General consultation" required></label><div><button class="button">Create appointment</button></div></form><?php endif;?></section>
<section class="panel"><h2>All appointments</h2><div class="table-wrap"><table><thead><tr><th>Patient</th><th>Date</th><th>Type</th><th>Doctor</th><th>Status</th><th>Update</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><?=e($r['full_name'])?></td><td><?=e(date('d M Y, H:i',strtotime($r['appointment_date'])))?></td><td><?=e($r['type'])?></td><td><?=e($r['doctor'])?></td><td><span class="badge"><?=e($r['status'])?></span></td><td><div class="actions"><a href="?id=<?=$r['appointment_id']?>&status=completed">Complete</a><a href="?id=<?=$r['appointment_id']?>&status=cancelled">Cancel</a></div></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="6" class="empty">No appointments yet.</td></tr><?php endif;?></tbody></table></div></section>
<?php require 'footer.php';?>
