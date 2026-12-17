<?php require 'config.php';
$me=user();if(!$me)go('login.php');if($me['role']!=='admin')stop(403,'Только для администратора');
$id=isset($_GET['id'])?id_in($_GET):0;$err=[];
$v=['title'=>'','content'=>'','genre'=>''];
if($id&&!($v=q('SELECT * FROM books WHERE id=?',[$id])->fetch())&&$_SERVER['REQUEST_METHOD']!=='POST')stop(404,'Запись не найдена');
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();
 if(str_in($_POST,'action')==='delete'){if(!q('DELETE FROM books WHERE id=?',[id_in($_POST)])->rowCount())stop(404,'Запись уже отсутствует');go('admin.php');}
 [$v,$err]=read_event($_POST);
 if(!$err){$p=[$v['title'],$v['content'],$v['genre']];
  if($id){if(!q('SELECT id FROM books WHERE id=?',[$id])->fetch())stop(404,'Запись не найдена');q('UPDATE books SET title=?,content=?,genre=? WHERE id=?',[...$p,$id]);}
  else q('INSERT INTO books(title,content,genre) VALUES(?,?,?)',$p);
  go('admin.php');}}
require 'includes/header.php';
foreach($err as $m)echo '<p class="error">'.e($m).'</p>'; ?>
<form method="post"><?=csrf_field()?><label>Название<input name="title" value="<?=e($v['title']??'')?>"></label><label>Описание<textarea name="content" rows="5"><?=e($v['content']??'')?></textarea></label><label>Жанр<select name="genre"><?php foreach(CATS as $c) echo '<option'.($c===($v['genre']??'')?' selected':'').'>'.$c.'</option>'; ?></select></label><button>Сохранить</button></form>
<?php foreach(q('SELECT id,title FROM books ORDER BY id') as $r): ?>
<article><?=e($r['title'])?> <a href="?id=<?=$r['id']?>">Изменить</a><form method="post" onsubmit="return confirm('Удалить запись?')"><?=csrf_field()?><input type="hidden" name="id" value="<?=$r['id']?>"><button name="action" value="delete">Удалить</button></form></article>
<?php endforeach; require 'includes/footer.php';
