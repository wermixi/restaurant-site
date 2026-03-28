<?php
/**
 * API: Получение данных одного блюда по ID
 * Используется для заполнения формы редактирования
 */

session_start();
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Проверка авторизации и прав администратора
if (!isLoggedIn() || !isAdmin()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Доступ запрещен']);
    exit;
}

// Получение ID из GET-параметра
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Неверный ID блюда']);
    exit;
}

// Загрузка меню
$menu = loadData('menu.json');

// Поиск блюда по ID
$foundItem = null;
foreach ($menu as $item) {
    if ($item['id'] === $id) {
        $foundItem = $item;
        break;
    }
}

if ($foundItem === null) {
    echo json_encode(['success' => false, 'error' => 'Блюдо не найдено']);
    exit;
}

// Возвращаем данные
echo json_encode(['success' => true, 'item' => $foundItem]);
?>