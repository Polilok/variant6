<?php require 'config.php';
$id=id_in($_GET);$r=q('SELECT * FROM books WHERE id=?',[$id])->fetch();if(!$r)stop(404,'Запись не найдена');
require 'includes/header.php'; ?>
<h2><?=e($r['title'])?></h2><p><span class="badge"><?=e($r['genre'])?></span></p><p><?=nl2br(e($r['content']))?></p>
<form method="post" action="saved.php"><?=csrf_field()?><input type="hidden" name="id" value="<?=$id?>"><button name="action" value="add">В избранное</button></form>
<?php require 'includes/footer.php';
