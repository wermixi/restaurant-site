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

$wines = loadData('wine.json');
$found = false;
$imageToDelete = null;

foreach ($wines as $key => $item) {
    if ($item['id'] === $id) {
        $imageToDelete = $item['image'] ?? null;
        unset($wines[$key]);
        $found = true;
        break;
    }
}

if (!$found) {
    echo json_encode(['success' => false, 'error' => 'Вино не найдено']);
    exit;
}

$wines = array_values($wines);
saveData('wine.json', $wines);

// Удаляем изображение, если оно не заглушка
if ($imageToDelete && $imageToDelete !== 'wine_placeholder.jpg') {
    $uploadDir = __DIR__ . '/../uploads/';
    if (file_exists($uploadDir . $imageToDelete)) {
        unlink($uploadDir . $imageToDelete);
    }
}

echo json_encode(['success' => true]);
?>