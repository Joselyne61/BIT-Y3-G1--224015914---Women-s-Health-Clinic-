<?php
require_once 'config.php'; require_login(); verify_csrf();$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $patient=(int)($_POST['patient_id']??0);$week=$_POST['pregnancy_week']??'';$date=$_POST['visit_date']??'';
 if(!$patient||!$date||($week!=='' && ((int)$week<1||(int)$week>45)))$error='Enter a patient, visit date and a pregnancy week between 1 and 45.';
 else{$stmt=$pdo->prepare('INSERT INTO maternal_records(patient_id,pregnancy_week,visit_date,notes) VALUES(?,?,?,?)');$stmt->execute([$patient,$week===''?null:(int)$week,$date,trim($_POST['notes']??'')]);header('Location: maternal_records.php?added=1');exit;}
}
$patients=$pdo->query('SELECT patient_id,full_name FROM patients ORDER BY full_name')->fetchAll();
$rows=$pdo->query('SELECT m.*,p.full_name FROM maternal_records m JOIN patients p ON p.patient_id=m.patient_id ORDER BY m.visit_date DESC')->fetchAll();
$page_title='Maternal records';require 'header.php';
?>
<div class="page-heading"><div><p class="eyebrow">MATERNAL CARE</p><h1>Maternal records</h1><p class="muted">Record pregnancy-related clinic visits.</p></div></div>
<?php if(isset($_GET['added'])):?><div class="success">Maternal record saved.</div><?php endif;?><?php if($error):?><div class="alert"><?=e($error)?></div><?php endif;?>
<section class="panel"><h2>Add a visit record</h2><?php if(!$patients):?><p class="empty">Add a patient first.</p><?php else:?>
<form method="post" class="form-grid"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Patient<select name="patient_id" required><option value="">Choose patient</option><?php foreach($patients as $p):?><option value="<?=$p['patient_id']?>"><?=e($p['full_name'])?></option><?php endforeach;?></select></label><label>Pregnancy week<input type="number" name="pregnancy_week" min="1" max="45"></label><label>Visit date<input type="date" name="visit_date" required></label><label class="wide">Visit notes<textarea name="notes" rows="3" placeholder="Enter appropriate clinical notes..."></textarea></label><div><button class="button">Save record</button></div></form><?php endif;?></section>
<section class="panel"><h2>Visit history</h2><div class="table-wrap"><table><thead><tr><th>Patient</th><th>Pregnancy week</th><th>Visit date</th><th>Notes</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><?=e($r['full_name'])?></td><td><?=e($r['pregnancy_week'] ?: '—')?></td><td><?=e($r['visit_date'])?></td><td><?=e($r['notes'] ?: '—')?></td></tr><?php endforeach;?><?php if(!$rows):?><tr><td colspan="4" class="empty">No maternal records yet.</td></tr><?php endif;?></tbody></table></div></section>
<?php require 'footer.php';?>
