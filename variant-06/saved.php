<?php require 'config.php';
if($_SERVER['REQUEST_METHOD']==='POST'){csrf_check();$id=id_in($_POST);
 if(str_in($_POST,'action')==='remove')unset($_SESSION['saved'][$id]);
 elseif(q('SELECT id FROM books WHERE id=?',[$id])->fetch())$_SESSION['saved'][$id]=true;
 go('saved.php');}
require 'includes/header.php';$any=false;
foreach(array_keys($_SESSION['saved']??[]) as $id){$r=q('SELECT * FROM books WHERE id=?',[$id])->fetch();if(!$r)continue;$any=true;card($r);
 echo '<form method="post">'.csrf_field().'<input type="hidden" name="id" value="'.$id.'"><button name="action" value="remove">Убрать</button></form>';}
if(!$any)echo '<p>Избранное пусто</p>';
require 'includes/footer.php';
