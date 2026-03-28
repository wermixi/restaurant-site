<?php
/**
 * API: Обновление данных блюда
 * Используется для сохранения изменений после редактирования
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

// Получение данных из POST
$id = intval($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$price = floatval($_POST['price'] ?? 0);
$description = trim($_POST['description'] ?? '');
$category = $_POST['category'] ?? 'main';

// Валидация данных
$errors = [];
if ($id <= 0) $errors[] = 'Неверный ID блюда';
if (empty($name)) $errors[] = 'Название блюда обязательно';
if ($price <= 0) $errors[] = 'Цена должна быть больше 0';
if (empty($description)) $errors[] = 'Описание обязательно';
if (strlen($description) < 10) $errors[] = 'Описание должно быть не менее 10 символов';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'error' => implode(', ', $errors)]);
    exit;
}

// Загрузка меню
$menu = loadData('menu.json');

// Поиск блюда по ID и обновление
$found = false;
$oldImage = null;

foreach ($menu as $key => $item) {
    if ($item['id'] === $id) {
        $oldImage = $item['image'] ?? 'placeholder.jpg';
        
        // Обновляем данные
        $menu[$key]['name'] = htmlspecialchars($name);
        $menu[$key]['price'] = $price;
        $menu[$key]['description'] = htmlspecialchars($description);
        $menu[$key]['category'] = $category;
        
        // Обработка нового изображения
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $newImageName = uniqid() . '.' . $ext;
            $uploadFile = $uploadDir . $newImageName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                // Удаляем старое изображение, если оно не заглушка
                if ($oldImage !== 'placeholder.jpg' && file_exists($uploadDir . $oldImage)) {
                    unlink($uploadDir . $oldImage);
                }
                $menu[$key]['image'] = $newImageName;
            }
        }
        
        $found = true;
        break;
    }
}

if (!$found) {
    echo json_encode(['success' => false, 'error' => 'Блюдо не найдено']);
    exit;
}

// Сохранение изменений
saveData('menu.json', $menu);

echo json_encode(['success' => true]);
?>