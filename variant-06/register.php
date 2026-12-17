<?php require 'config.php';$err='';$n=$m='';
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$n=str_in($_POST,'name');$m=str_in($_POST,'email');
 $p=$_POST['password']??'';$c=$_POST['confirmation']??'';
 if(mb_strlen($n)<2||mb_strlen($n)>100||!filter_var($m,FILTER_VALIDATE_EMAIL)||!is_string($p)||strlen($p)<12||strlen($p)>72||$p!==$c)$err='Проверьте имя, email и пароль (12–72 байта, оба поля совпадают)';
 else try{q("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'user')",[$n,$m,password_hash($p,PASSWORD_DEFAULT)]);go('login.php');}
 catch(PDOException $x){if($x->getCode()!=='23000')throw $x;$err='Такой email уже есть';}}
require 'includes/header.php'; ?>
<p class="error"><?=e($err)?></p><form method="post"><?=csrf_field()?><input name="name" placeholder="Имя" value="<?=e($n)?>"><input type="email" name="email" placeholder="Email" value="<?=e($m)?>"><input type="password" name="password" placeholder="Пароль"><input type="password" name="confirmation" placeholder="Повтор пароля"><button>Зарегистрироваться</button></form>
<?php require 'includes/footer.php';
