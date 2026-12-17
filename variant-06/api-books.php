<?php

require 'config.php';

header('Content-Type: application/json; charset=utf-8');

function out(int $code, array $data): never
{
    http_response_code($code);
    exit(json_encode($data, JSON_UNESCAPED_UNICODE));
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $books = q('SELECT * FROM books ORDER BY id')->fetchAll();
    out(200, [
        'ok'    => true,
        'books' => $books,
    ]);
}

if ($method !== 'POST') {
    out(405, [
        'ok'    => false,
        'error' => 'Метод не поддерживается',
    ]);
}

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

$csrfToken = $_SERVER['HTTP_X_CSRF'] ?? '';
if (!hash_equals(csrf(), $csrfToken)) {
    out(403, [
        'ok'    => false,
        'error' => 'Неверный CSRF',
    ]);
}

foreach ($_POST as $value) {
    if (!is_string($value)) {
        out(400, [
            'ok'    => false,
            'error' => 'Неверный тип',
        ]);
    }
}

if (($_POST['action'] ?? '') === 'delete') {
    $id = (int) ($_POST['id'] ?? 0);
    $deletedCount = q('DELETE FROM books WHERE id = ?', [$id])->rowCount();

    out($deletedCount ? 200 : 404, [
        'ok'    => (bool) $deletedCount,
        'error' => $deletedCount ? null : 'Нет записи',
    ]);
}

[$values, $errors] = read_event($_POST);
if ($errors) {
    out(422, [
        'ok'    => false,
        'error' => implode('; ', $errors),
    ]);
}

q('INSERT INTO books (title, content, genre) VALUES (?, ?, ?)', array_values($values));

out(201, [
    'ok' => true,
]);
