<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Личный профиль</title>
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
        <header>
            <!-- PHP: header.php --><a class="brand" href="index.php">Книжная полка</a>
            <nav aria-label="Основная навигация">
                <a href="index.php">Главная</a>
                <a href="catalog.php">Книги</a>
                <a href="contacts.php">Контакты</a>
                <a href="saved.php">Избранное</a>
                <a href="login.php">Вход</a>
                <a href="admin.php">Управление</a>
            </nav>
        </header>
        <main class="guide" id="main">
            <h1>Личный профиль</h1>
            <p class="meta">Пример отображения после входа.</p>
            <!-- PHP: текущий пользователь, защита до HTML, no-store -->
            <dl>
                <dt>Имя</dt>
                <dd>Анна</dd>
                <dt>Email</dt>
                <dd>anna@example.test</dd>
                <dt>Роль</dt>
                <dd>Пользователь</dd>
            </dl>
            <p><a href="saved.php">Избранное</a></p>
            <form action="login.php" method="post">
                <!-- PHP: logout.php и csrf --><button disabled>Выйти</button>
            </form>
            <p class="notice">
                Учебный HTML-макет. Поиск, сохранение, вход и изменение записей появятся после
                интеграции PHP. <a href="README.php">Инструкция</a>.
            </p>
        </main>
        <footer>
            <!-- PHP: footer.php -->
            <p>Web-программирование · Учебный проект, 2026</p>
            <a href="README.php">План интеграции</a> · <a href="../assignments.php">Задания</a>
        </footer>
    </body>
</html>
