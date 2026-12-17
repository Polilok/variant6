<?php require 'config.php';header('Content-Type: application/json; charset=utf-8');
function out($c,$d){http_response_code($c);exit(json_encode($d,JSON_UNESCAPED_UNICODE));}
$m=$_SERVER['REQUEST_METHOD'];
if($m==='GET')out(200,['ok'=>true,'books'=>q('SELECT * FROM books ORDER BY id')->fetchAll()]);
if($m!=='POST')out(405,['ok'=>false,'error'=>'Метод не поддерживается']);
$me=user();if(!$me)out(401,['ok'=>false,'error'=>'Нужен вход']);
if($me['role']!=='admin')out(403,['ok'=>false,'error'=>'Нет прав']);
$t=$_SERVER['HTTP_X_CSRF']??'';if(!hash_equals(csrf(),$t))out(403,['ok'=>false,'error'=>'Неверный CSRF']);
foreach($_POST as $x)if(!is_string($x))out(400,['ok'=>false,'error'=>'Неверный тип']);
if(($_POST['action']??'')==='delete'){$n=q('DELETE FROM books WHERE id=?',[(int)($_POST['id']??0)])->rowCount();out($n?200:404,['ok'=>(bool)$n,'error'=>$n?null:'Нет записи']);}
[$v,$err]=read_event($_POST);if($err)out(422,['ok'=>false,'error'=>implode('; ',$err)]);
q('INSERT INTO books(title,content,genre) VALUES(?,?,?)',array_values($v));out(201,['ok'=>true]);
