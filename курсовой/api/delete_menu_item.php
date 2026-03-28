<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/auth.php';

if (!isLoggedIn() || !isAdmin()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Доступ запрещен']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$id = intval($input['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Неверный ID']);
    exit;
}

$menu = loadData('menu.json');
$found = false;
foreach ($menu as $key => $item) {
    if ($item['id'] === $id) {
        unset($menu[$key]);
        $found = true;
        break;
    }
}

if (!$found) {
    echo json_encode(['success' => false, 'error' => 'Блюдо не найдено']);
    exit;
}

$menu = array_values($menu);
saveData('menu.json', $menu);

echo json_encode(['success' => true]);
?>