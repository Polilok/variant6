<?php require 'config.php'; require 'includes/header.php';
[$n,$avg]=stats(q('SELECT title,genre FROM books')->fetchAll());
echo '<section class="hero"><h1>Найдите книгу для чтения</h1><p>Романы, рассказы и поэзия.</p><a class="button" href="catalog.php">Открыть каталог</a></section><h2>Последние обновления</h2><div class="grid">';
$stat="<p>Книг: $n, средняя длина названия: $avg</p>".genre_stat(q('SELECT genre FROM books')->fetchAll());
foreach(q('SELECT * FROM books ORDER BY created_at DESC,id DESC LIMIT 3') as $r)card($r);
echo '</div><h2>О проекте</h2>'.$stat;
require 'includes/footer.php';
