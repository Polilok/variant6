<?php

require 'config.php';

// Получение и валидация параметров фильтрации
$search = str_in($_GET, 'q');
$genre  = str_in($_GET, 'genre');
$sort   = str_in($_GET, 'sort') ?: 'new';

$orders = [
    'new'   => 'created_at DESC,id DESC',
    'old'   => 'created_at ASC,id ASC',
    'title' => 'title ASC,id ASC',
];

if (mb_strlen($search) > 100 || !isset($orders[$sort]) || ($genre !== '' && !in_array($genre, CATS, true))) {
    stop(400, 'Неверные параметры');
}

$page = isset($_GET['page']) ? id_in($_GET, 'page') : 1;

// Формирование условий SQL-запроса
$where  = ' WHERE 1';
$params = [];

if ($search !== '') {
    $where   .= ' AND title LIKE ?';
    $params[] = '%' . addcslashes($search, '%_\\') . '%';
}

if ($genre !== '') {
    $where   .= ' AND genre=?';
    $params[] = $genre;
}

// Подсчет общего количества записей и пагинация
$size  = 4;
$total = (int)q("SELECT COUNT(*) FROM books$where", $params)->fetchColumn();
$pages = max(1, (int)ceil($total / $size));
$page  = min($page, $pages);

$offset = ($page - 1) * $size;
$rows   = q(
    "SELECT * FROM books$where ORDER BY {$orders[$sort]} LIMIT ? OFFSET ?",
    [...$params, $size, $offset]
)->fetchAll();

require 'includes/header.php';
?>

<h1>Книги</h1>

<form class="filters">
    <label>
        Поиск
        <input name="q" maxlength="100" placeholder="Название" value="<?= e($search) ?>">
    </label>

    <label>
        Жанр
        <select name="genre">
            <option value="">Все</option>
            <?php foreach (CATS as $cat): ?>
                <option<?= $cat === $genre ? ' selected' : '' ?>><?= $cat ?></option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Порядок
        <select name="sort">
            <?php foreach (['new' => 'Сначала новые', 'old' => 'Сначала старые', 'title' => 'По названию'] as $key => $label): ?>
                <option value="<?= $key ?>"<?= $key === $sort ? ' selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>
    </label>

    <button>Найти</button>
</form>

<p>
    Видимых карточек: <b id="count"></b>
    <button id="toggle">Скрыть описания</button>
</p>

<div class="grid">
    <?php foreach ($rows as $row) card($row); ?>
</div>

<?php if (!$rows): ?>
    <p>Ничего не найдено</p>
<?php endif; ?>

<?php if ($pages > 1): ?>
    <?php for ($i = 1; $i <= $pages; $i++): ?>
        <?php if ($i === $page): ?>
            <b><?= $i ?></b>
        <?php else: ?>
            <a href="?<?= e(http_build_query(['q' => $search, 'genre' => $genre, 'sort' => $sort, 'page' => $i])) ?>"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>
<?php endif; ?>

<script src="catalog.js"></script>

<?php require 'includes/footer.php'; ?>
