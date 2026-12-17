<?php
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function stop($code,$msg){http_response_code($code);exit(e($msg));}
function str_in($a,$k){$v=$a[$k]??'';if(!is_string($v))stop(400,'Неверный тип параметра');return trim($v);}
function id_in($a,$k='id'){$v=str_in($a,$k);if(!ctype_digit($v)||$v<1)stop(400,'Неверный id');return (int)$v;}
function q($sql,$p=[]){global $pdo;$s=$pdo->prepare($sql);foreach(array_values($p) as $i=>$v)$s->bindValue($i+1,$v,is_int($v)?PDO::PARAM_INT:PDO::PARAM_STR);$s->execute();return $s;}
function csrf(){return $_SESSION['csrf']??=bin2hex(random_bytes(32));}
function csrf_field(){return '<input type="hidden" name="csrf" value="'.csrf().'">';}
function csrf_check(){$t=$_POST['csrf']??$_SERVER['HTTP_X_CSRF']??'';if(!is_string($t)||!hash_equals(csrf(),$t))stop(403,'Неверный CSRF');}
function user(){return isset($_SESSION['uid'])?(q('SELECT id,name,email,role FROM users WHERE id=?',[$_SESSION['uid']])->fetch()?:null):null;}
function go($url){header('Location: '.$url,true,303);exit;}
const CATS=['Роман','Рассказ','Поэзия'];
function read_event($a){
  $v=[];foreach(['title','content','genre'] as $k)$v[$k]=str_in($a,$k);
  $err=[];
  if(mb_strlen($v['title'])<3||mb_strlen($v['title'])>120)$err['title']='Название: 3–120 символов';
  if(mb_strlen($v['content'])<20||mb_strlen($v['content'])>3000)$err['content']='Описание: 20–3000 символов';
  if(!in_array($v['genre'],CATS,true))$err['genre']='Выберите жанр из списка';
  return [$v,$err];
}
function stats($rows){$n=count($rows);return [$n,$n?round(array_sum(array_map(fn($r)=>mb_strlen($r['title']),$rows))/$n,1):0];}
// Пункт 4: количество книг по жанрам и самый частый жанр реализуйте сами
function genre_stat($rows){return '';}
function card($r){$url='detail.php?id='.(int)$r['id'];
  echo '<article><span class="badge">'.e($r['genre']).'</span><h2><a href="'.$url.'">'.e($r['title']).'</a></h2><div class="date">Добавлено '.e(date('d.m.Y',strtotime($r['created_at']))).'</div><p class="text">'.e(mb_strimwidth($r['content'],0,120,'…')).'</p><a href="'.$url.'">Подробнее</a></article>';}
