<?php
require_once 'config.php'; require_login(); verify_csrf();
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name=trim($_POST['full_name']??'');
  if ($name==='') $error='Patient name is required.';
  else {
    $stmt=$pdo->prepare('INSERT INTO patients(full_name,dob,phone,address) VALUES(?,?,?,?)');
    $stmt->execute([$name,($_POST['dob']??'') ?: null,trim($_POST['phone']??''),trim($_POST['address']??'')]);
    header('Location: patients.php?added=1'); exit;
  }
}
$patients=$pdo->query('SELECT * FROM patients ORDER BY patient_id DESC')->fetchAll();
$page_title='Patients'; require 'header.php';
?>
<div class="page-heading"><div><p class="eyebrow">PATIENT DIRECTORY</p><h1>Patients</h1><p class="muted">Register and view patient contact information.</p></div></div>
<?php if(isset($_GET['added'])):?><div class="success">Patient added successfully.</div><?php endif;?>
<?php if($error):?><div class="alert"><?=e($error)?></div><?php endif;?>
<section class="panel"><h2>Add a patient</h2><form method="post" class="form-grid"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Full name<input name="full_name" required></label><label>Date of birth<input type="date" name="dob"></label><label>Phone<input name="phone"></label><label>Address<input name="address"></label><div><button class="button">Save patient</button></div></form></section>
<section class="panel"><div class="panel-heading"><h2>Registered patients</h2><span class="muted"><?=count($patients)?> total</span></div><div class="table-wrap"><table><thead><tr><th>ID</th><th>Full name</th><th>Date of birth</th><th>Phone</th><th>Address</th></tr></thead><tbody>
<?php foreach($patients as $p):?><tr><td>#<?=e($p['patient_id'])?></td><td><?=e($p['full_name'])?></td><td><?=e($p['dob'] ?: '—')?></td><td><?=e($p['phone'] ?: '—')?></td><td><?=e($p['address'] ?: '—')?></td></tr><?php endforeach;?>
<?php if(!$patients):?><tr><td colspan="5" class="empty">No patients registered yet.</td></tr><?php endif;?>
</tbody></table></div></section>
<?php require 'footer.php';?>
