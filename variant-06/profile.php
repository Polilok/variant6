<?php require 'config.php';
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();unset($_SESSION['uid']);session_regenerate_id(true);go('login.php');}
if(!user())go('login.php');require 'includes/header.php'; ?>
<p><?=e($me['name'])?>, <?=e($me['email'])?>, роль: <?=e($me['role'])?></p><form method="post"><?=csrf_field()?><button>Выйти</button></form>
<?php require 'includes/footer.php';
