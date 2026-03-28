<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/auth.php';

if (!isLoggedIn() || !isAdmin()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Доступ запрещен']);
    exit;
}

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Неверный ID']);
    exit;
}

$wines = loadData('wine.json');
$foundItem = null;
foreach ($wines as $item) {
    if ($item['id'] === $id) {
        $foundItem = $item;
        break;
    }
}

if ($foundItem === null) {
    echo json_encode(['success' => false, 'error' => 'Вино не найдено']);
    exit;
}

echo json_encode(['success' => true, 'item' => $foundItem]);
?>