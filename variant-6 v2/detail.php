<?php
declare(strict_types=1);

$siteTitle = 'Художественная библиотека';
$pageTitle = 'Карточка книги';

require_once __DIR__ . '/includes/db.php';

function esc($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$book = null;

if ($id !== null && $id !== false) {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('SELECT id, title, content, genre, created_at FROM books WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    if ($row !== false) {
        $book = $row;
        $pageTitle = (string)$book['title'];
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<?php if ($book === null): ?>
    <h1>Запись не найдена</h1>
    <p>Книга с таким ID отсутствует в базе данных.</p>
    <p><a href="catalog.php">Вернуться в каталог</a></p>
<?php else: ?>
    <article class="card">
        <span class="tag"><?= esc($book['genre']) ?></span>
        <h1><?= esc($book['title']) ?></h1>
        <p class="meta">Дата добавления: <time datetime="<?= esc($book['created_at']) ?>"><?= esc($book['created_at']) ?></time></p>
        <p><?= esc($book['content']) ?></p>
    </article>
    <p><a href="catalog.php">Назад в каталог</a></p>
<?php endif; ?>
<?php
require_once __DIR__ . '/includes/footer.php';