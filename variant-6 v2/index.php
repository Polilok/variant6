<?php
declare(strict_types=1);

$siteTitle = 'Художественная библиотека';
$pageTitle = 'Главная';

require_once __DIR__ . '/includes/books_data.php';
require_once __DIR__ . '/includes/header.php';

function esc($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function calcBookStats(array $items): array
{
    $total = count($items);
    $totalTitleChars = 0;
    $byGenre = [
        'Роман' => 0,
        'Рассказ' => 0,
        'Поэзия' => 0,
    ];

    foreach ($items as $item) {
        $title = (string)($item['title'] ?? '');
        $totalTitleChars += mb_strlen($title, 'UTF-8');

        $genre = (string)($item['genre'] ?? '');
        if (array_key_exists($genre, $byGenre)) {
            $byGenre[$genre]++;
        }
    }

    $avgTitleLength = $total > 0 ? round($totalTitleChars / $total, 1) : 0.0;
    $maxGenreCount = $total > 0 ? max($byGenre) : 0;
    $topGenres = [];

    if ($maxGenreCount > 0) {
        foreach ($byGenre as $genre => $count) {
            if ($count === $maxGenreCount) {
                $topGenres[] = $genre;
            }
        }
    }

    return [
        'total' => $total,
        'avg_title_length' => $avgTitleLength,
        'by_genre' => $byGenre,
        'top_genres' => $topGenres,
    ];
}

$stats = calcBookStats($books);
$latestBooks = array_slice($books, -3);
?>
            <section class="hero">
                <h1><?= esc($siteTitle) ?></h1>
                <p>Книги для учёбы, любопытства и свободного чтения.</p>
                <a class="button" href="catalog.php">Открыть каталог</a>
            </section>

            <section aria-label="Статистика">
                <h2>Статистика</h2>
                <p>
                    Количество записей: <strong><?= (int)$stats['total'] ?></strong> ·
                    Средняя длина заголовка: <strong><?= esc((string)$stats['avg_title_length']) ?></strong> симв.
                </p>
                <p>
                    По жанрам:
                    Роман — <strong><?= (int)$stats['by_genre']['Роман'] ?></strong>,
                    Рассказ — <strong><?= (int)$stats['by_genre']['Рассказ'] ?></strong>,
                    Поэзия — <strong><?= (int)$stats['by_genre']['Поэзия'] ?></strong>.
                    <?php if (!empty($stats['top_genres'])): ?>
                        Жанр с наибольшим числом книг: <strong><?= esc(implode(', ', $stats['top_genres'])) ?></strong>.
                    <?php endif; ?>
                </p>
            </section>

            <h2>Последние 3 записи</h2>
            <div class="grid">
                <?php foreach ($latestBooks as $book): ?>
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