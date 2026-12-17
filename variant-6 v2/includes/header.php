<?php
declare(strict_types=1);

$siteTitle = $siteTitle ?? 'Художественная библиотека';
$pageTitle = $pageTitle ?? $siteTitle;
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?> — <?= htmlspecialchars($siteTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <a class="skip" href="#main">К содержимому</a>
  <header>
    <a class="brand" href="index.php"><?= htmlspecialchars($siteTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></a>
    <nav aria-label="Основная навигация">
      <a href="index.php">Главная</a>
      <a href="catalog.php">Каталог</a>
      <a href="saved.php">Избранное</a>
      <a href="contacts.php">Контакты</a>
      <a href="admin.php">Управление</a>
      <a href="profile.php">Профиль</a>
      <a href="login.php">Войти</a>
      <a href="register.php">Регистрация</a>
    </nav>
  </header>
  <main id="main">