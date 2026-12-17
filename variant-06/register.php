<?php

require 'config.php';

$error = '';
$name  = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $name         = str_in($_POST, 'name');
    $email        = str_in($_POST, 'email');
    $password     = $_POST['password'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    // Валидация полей формы
    $isInvalid = mb_strlen($name) < 2
        || mb_strlen($name) > 100
        || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || !is_string($password)
        || strlen($password) < 12
        || strlen($password) > 72
        || $password !== $confirmation;

    if ($isInvalid) {
        $error = 'Проверьте имя, email и пароль (12–72 байта, оба поля совпадают)';
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            q("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'user')", [$name, $email, $hash]);
            go('login.php');
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $error = 'Такой email уже есть';
        }
    }
}

require 'includes/header.php';
?>

<p class="error"><?= e($error) ?></p>

<form method="post">
    <?= csrf_field() ?>
    <input name="name" placeholder="Имя" value="<?= e($name) ?>">
    <input type="email" name="email" placeholder="Email" value="<?= e($email) ?>">
    <input type="password" name="password" placeholder="Пароль">
    <input type="password" name="confirmation" placeholder="Повтор пароля">
    <button>Зарегистрироваться</button>
</form>

<?php require 'includes/footer.php'; ?>
