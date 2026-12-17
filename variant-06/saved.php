<?php

require 'config.php';

// Обработка добавления или удаления книги из избранного
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $id = id_in($_POST);

    if (str_in($_POST, 'action') === 'remove') {
        unset($_SESSION['saved'][$id]);
    } elseif (q('SELECT id FROM books WHERE id=?', [$id])->fetch()) {
        $_SESSION['saved'][$id] = true;
    }

    go('saved.php');
}

require 'includes/header.php';

$hasSaved = false;
$savedIds = array_keys($_SESSION['saved'] ?? []);
?>

<?php foreach ($savedIds as $id): ?>
    <?php
    $book = q('SELECT * FROM books WHERE id=?', [$id])->fetch();
    if (!$book) {
        continue;
    }
    $hasSaved = true;
    ?>

    <?php card($book); ?>

    <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <button name="action" value="remove">Убрать</button>
    </form>
<?php endforeach; ?>

<?php if (!$hasSaved): ?>
    <p>Избранное пусто</p>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
