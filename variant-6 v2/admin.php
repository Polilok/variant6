<?php
declare(strict_types=1);

$siteTitle = 'Художественная библиотека';
$pageTitle = 'Добавление книги';

require_once __DIR__ . '/includes/db.php';

$allowedGenres = ['Роман', 'Рассказ', 'Поэзия'];
$errors = [];
$createdBook = null;

$values = [
    'title' => '',
    'content' => '',
    'genre' => 'Рассказ',
];

function esc($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $rawTitle = $_POST['title'] ?? '';
    $rawContent = $_POST['content'] ?? '';
    $rawGenre = $_POST['genre'] ?? '';

    if (is_array($rawTitle)) {
        $errors[] = 'Поле названия должно быть строкой, а не массивом.';
    } else {
        $values['title'] = trim((string)$rawTitle);
    }

    if (is_array($rawContent)) {
        $errors[] = 'Поле описания должно быть строкой, а не массивом.';
    } else {
        $values['content'] = trim((string)$rawContent);
    }

    if (is_array($rawGenre)) {
        $errors[] = 'Поле жанра должно быть строкой.';
    } else {
        $genreTrimmed = trim((string)$rawGenre);
        if (in_array($genreTrimmed, $allowedGenres, true)) {
            $values['genre'] = $genreTrimmed;
        } else {
            $errors[] = 'Выберите жанр из списка: Роман, Рассказ или Поэзия.';
        }
    }

    if (!is_array($rawTitle)) {
        $titleLen = mb_strlen($values['title'], 'UTF-8');
        if ($titleLen < 3 || $titleLen > 120) {
            $errors[] = 'Название должно содержать от 3 до 120 символов.';
        }
    }

    if (!is_array($rawContent)) {
        $contentLen = mb_strlen($values['content'], 'UTF-8');
        if ($contentLen < 20 || $contentLen > 3000) {
            $errors[] = 'Описание должно содержать от 20 до 3000 символов.';
        }
    }

    if (empty($errors)) {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO books (title, content, genre, created_at) VALUES (:title, :content, :genre, CURDATE())'
        );
        $stmt->execute([
            'title' => $values['title'],
            'content' => $values['content'],
            'genre' => $values['genre'],
        ]);

        $createdBook = $values;
        $values = [
            'title' => '',
            'content' => '',
            'genre' => 'Рассказ',
        ];
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<h1>Управление книгами</h1>

<?php if (!empty($errors)): ?>
    <div class="notice" role="alert">
        <strong>Ошибки заполнения:</strong>
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if ($createdBook !== null): ?>
    <div class="notice">
        Книга сохранена в базу данных: <strong><?= esc($createdBook['title']) ?></strong> (<?= esc($createdBook['genre']) ?>).
    </div>
<?php endif; ?>

<form method="post" action="admin.php" class="form">
    <label>
        Название книги (3–120 символов)
        <input type="text" name="title" value="<?= esc($values['title']) ?>" required>
    </label>

    <label>
        Жанр
        <select name="genre">
            <?php foreach ($allowedGenres as $g): ?>
                <option value="<?= esc($g) ?>" <?= $values['genre'] === $g ? 'selected' : '' ?>><?= esc($g) ?></option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Описание (20–3000 символов)
        <textarea name="content" required><?= esc($values['content']) ?></textarea>
    </label>

    <button type="submit">Сохранить в базу</button>
</form>
<?php
require_once __DIR__ . '/includes/footer.php';