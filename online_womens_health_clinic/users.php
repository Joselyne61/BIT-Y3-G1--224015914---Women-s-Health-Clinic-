<?php
require_once 'config.php';require_login();if(!is_admin()){http_response_code(403);exit('Access denied.');}verify_csrf();$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $username=trim($_POST['username']??'');$email=trim($_POST['email']??'');$password=$_POST['password']??'';$role=$_POST['role']??'doctor';
 if(!$username||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<8||!in_array($role,['admin','doctor','receptionist'],true))$error='Enter a username, valid email, password of at least 8 characters and valid role.';
 else{try{$stmt=$pdo->prepare('INSERT INTO users(username,email,password_hash,role) VALUES(?,?,?,?)');$stmt->execute([$username,$email,password_hash($password,PASSWORD_DEFAULT),$role]);header('Location: users.php?added=1');exit;}catch(PDOException $e){$error='That username or email may already be registered.';}}
}
$rows=$pdo->query('SELECT user_id,username,email,role,created_at FROM users ORDER BY user_id DESC')->fetchAll();$page_title='Users';require 'header.php';
?>
<div class="page-heading"><div><p class="eyebrow">ACCESS MANAGEMENT</p><h1>Users</h1><p class="muted">Create doctor and staff accounts. Admin access only.</p></div></div>
<?php if(isset($_GET['added'])):?><div class="success">User account created.</div><?php endif;?><?php if($error):?><div class="alert"><?=e($error)?></div><?php endif;?>
<section class="panel"><h2>Create a user</h2><form method="post" class="form-grid"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Username<input name="username" required></label><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" minlength="8" required></label><label>Role<select name="role"><option value="doctor">Doctor</option><option value="receptionist">Receptionist</option><option value="admin">Admin</option></select></label><div><button class="button">Create account</button></div></form></section>
<section class="panel"><h2>System users</h2><div class="table-wrap"><table><thead><tr><th>Username</th><th>Email</th><th>Role</th><th>Created</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><?=e($r['username'])?></td><td><?=e($r['email'])?></td><td><?=e($r['role'])?></td><td><?=e($r['created_at'])?></td></tr><?php endforeach;?></tbody></table></div></section>
<?php require 'footer.php';?>
