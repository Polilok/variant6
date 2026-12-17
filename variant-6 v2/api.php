<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$dataFile = __DIR__ . '/includes/books_data.php';
if (!is_file($dataFile)) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'Файл данных не найден',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once $dataFile;

if (!isset($books) || !is_array($books)) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'Некорректный формат данных',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$json = json_encode([
    'ok' => true,
    'count' => count($books),
    'books' => $books,
], JSON_UNESCAPED_UNICODE);

if ($json === false) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'Ошибка кодирования JSON',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo $json;