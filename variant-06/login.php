<?php require 'config.php';$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$u=q('SELECT id,password FROM users WHERE email=?',[str_in($_POST,'email')])->fetch();$p=$_POST['password']??'';
 if($u&&is_string($p)&&password_verify($p,$u['password'])){session_regenerate_id(true);$_SESSION['uid']=$u['id'];go('profile.php');}
 $err='Неверный email или пароль';}
require 'includes/header.php'; ?>
<p class="error"><?=e($err)?></p><form method="post"><?=csrf_field()?><input type="email" name="email" placeholder="Email"><input type="password" name="password" placeholder="Пароль"><button>Войти</button></form>
<?php require 'includes/footer.php';
