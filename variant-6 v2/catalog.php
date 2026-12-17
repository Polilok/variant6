<?php
declare(strict_types=1);

$siteTitle = 'Художественная библиотека';
$pageTitle = 'Каталог';

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';

function esc($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$pdo = getDbConnection();
$stmt = $pdo->query('SELECT id, title, content, genre, created_at FROM books ORDER BY id ASC');
$books = $stmt->fetchAll();
?>
<h1>Каталог книг</h1>
<p>Всего записей в базе: <strong><?= count($books) ?></strong></p>

<div class="grid">
    <?php foreach ($books as $book): ?>
        <article class="card">
            <span class="tag"><?= esc($book['genre']) ?></span>
            <h2><a href="detail.php?id=<?= (int)$book['id'] ?>"><?= esc($book['title']) ?></a></h2>
            <p class="meta"><time datetime="<?= esc($book['created_at']) ?>"><?= esc($book['created_at']) ?></time></p>
            <p><?= esc($book['content']) ?></p>
            <a href="detail.php?id=<?= (int)$book['id'] ?>">Подробнее</a>
        </article>
    <?php endforeach; ?>
</div>
<?php
require_once __DIR__ . '/includes/footer.php';