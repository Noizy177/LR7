<?php

require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET' && field($_GET, 'tool') === 'time') {
    $result = processTool('time', [], []);
} elseif ($method === 'POST') {
    $result = postResult(requestTool());
} elseif ($method === 'GET') {
    $result = ['error' => 'Инструмент не найден.', 'status' => 404];
} else {
    header('Allow: GET, POST');
    $result = ['error' => 'Метод запроса не поддерживается.', 'status' => 405];
}

http_response_code($result['status'] ?? 200);
unset($result['status']);
echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
