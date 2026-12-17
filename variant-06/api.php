<?php

require 'config.php';

header('Content-Type: application/json; charset=utf-8');

function out($code, $data)
{
    http_response_code($code);
    exit(json_encode($data, JSON_UNESCAPED_UNICODE));
}

$method = $_SERVER['REQUEST_METHOD'];

// Получение списка всех книг
if ($method === 'GET') {
    $books = q('SELECT * FROM books ORDER BY id')->fetchAll();
    out(200, [
        'ok'    => true,
        'books' => $books,
    ]);
}

// Разрешаем только POST для остальных операций
if ($method !== 'POST') {
    out(405, [
        'ok'    => false,
        'error' => 'Метод не поддерживается',
    ]);
}

// Проверка авторизации и прав администратора
$me = user();

if (!$me) {
    out(401, [
        'ok'    => false,
        'error' => 'Нужен вход',
    ]);
}

if ($me['role'] !== 'admin') {
    out(403, [
        'ok'    => false,
        'error' => 'Нет прав',
    ]);
}

// Проверка CSRF-токена
$token = $_SERVER['HTTP_X_CSRF'] ?? '';

if (!hash_equals(csrf(), $token)) {
    out(403, [
        'ok'    => false,
        'error' => 'Неверный CSRF',
    ]);
}

// Проверка типов входящих данных
foreach ($_POST as $value) {
    if (!is_string($value)) {
        out(400, [
            'ok'    => false,
            'error' => 'Неверный тип',
        ]);
    }
}

// Удаление книги
if (($_POST['action'] ?? '') === 'delete') {
    $id      = (int)($_POST['id'] ?? 0);
    $deleted = q('DELETE FROM books WHERE id=?', [$id])->rowCount();

    out($deleted ? 200 : 404, [
        'ok'    => (bool)$deleted,
        'error' => $deleted ? null : 'Нет записи',
    ]);
}

// Валидация и добавление новой книги
[$values, $errors] = read_event($_POST);

if ($errors) {
    out(422, [
        'ok'    => false,
        'error' => implode('; ', $errors),
    ]);
}

q('INSERT INTO books(title,content,genre) VALUES(?,?,?)', array_values($values));

out(201, [
    'ok' => true,
]);
