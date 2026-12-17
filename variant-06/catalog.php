<?php require 'config.php';
$s=str_in($_GET,'q');$d=str_in($_GET,'genre');$sort=str_in($_GET,'sort')?:'new';
$orders=['new'=>'created_at DESC,id DESC','old'=>'created_at ASC,id ASC','title'=>'title ASC,id ASC'];
if(mb_strlen($s)>100||!isset($orders[$sort])||($d!==''&&!in_array($d,CATS,true)))stop(400,'Неверные параметры');
$page=isset($_GET['page'])?id_in($_GET,'page'):1;
$w=' WHERE 1';$p=[];
if($s!==''){$w.=' AND title LIKE ?';$p[]='%'.addcslashes($s,'%_\\').'%';}
if($d!==''){$w.=' AND genre=?';$p[]=$d;}
$size=4;$total=(int)q("SELECT COUNT(*) FROM books$w",$p)->fetchColumn();
$pages=max(1,(int)ceil($total/$size));$page=min($page,$pages);
$rows=q("SELECT * FROM books$w ORDER BY {$orders[$sort]} LIMIT ? OFFSET ?",[...$p,$size,($page-1)*$size])->fetchAll();
require 'includes/header.php'; ?>
<h1>Книги</h1>
<form class="filters"><label>Поиск<input name="q" maxlength="100" placeholder="Название" value="<?=e($s)?>"></label><label>Жанр<select name="genre"><option value="">Все</option><?php foreach(CATS as $c) echo '<option'.($c===$d?' selected':'').'>'.$c.'</option>'; ?></select></label><label>Порядок<select name="sort"><?php foreach(['new'=>'Сначала новые','old'=>'Сначала старые','title'=>'По названию'] as $k=>$l) echo "<option value=\"$k\"".($k===$sort?' selected':'').">$l</option>"; ?></select></label><button>Найти</button></form>
<p>Видимых карточек: <b id="count"></b> <button id="toggle">Скрыть описания</button></p>
<?php echo '<div class="grid">'; foreach($rows as $r)card($r); echo '</div>'; if(!$rows)echo '<p>Ничего не найдено</p>';
if($pages>1)for($i=1;$i<=$pages;$i++)echo $i===$page?"<b>$i</b> ":'<a href="?'.e(http_build_query(['q'=>$s,'genre'=>$d,'sort'=>$sort,'page'=>$i])).'">'.$i.'</a> '; ?>
<script src="catalog.js"></script>
<?php require 'includes/footer.php';
