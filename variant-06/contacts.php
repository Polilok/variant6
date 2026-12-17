<?php require 'config.php'; require 'includes/header.php';
echo '<h1>Контакты</h1>';
foreach(q('SELECT * FROM contacts') as $c)echo '<div class="grid"><div><h2>'.e($c['name']).'</h2><p><a href="mailto:'.e($c['email']).'">'.e($c['email']).'</a></p><p>'.e($c['address']).'</p></div><div><h2>Часы работы</h2><p>'.e($c['working_hours']).'</p></div></div>';
require 'includes/footer.php';
