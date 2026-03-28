<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/auth.php';

if (!isLoggedIn() || !isAdmin()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Доступ запрещен']);
    exit;
}

$id = intval($_POST['id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$price = floatval($_POST['price'] ?? 0);
$type = trim($_POST['type'] ?? '');
$region = trim($_POST['region'] ?? '');
$vintage = intval($_POST['vintage'] ?? 0);
$grape = trim($_POST['grape'] ?? '');
$alcohol = floatval($_POST['alcohol'] ?? 0);
$description = trim($_POST['description'] ?? '');
$pairing = trim($_POST['pairing'] ?? '');

$errors = [];
if ($id <= 0) $errors[] = 'Неверный ID';
if (empty($name)) $errors[] = 'Название обязательно';
if ($price <= 0) $errors[] = 'Цена должна быть больше 0';
if (empty($type)) $errors[] = 'Тип вина обязателен';
if (empty($region)) $errors[] = 'Регион обязателен';
if ($vintage < 1900 || $vintage > date('Y')) $errors[] = 'Некорректный год';
if (empty($grape)) $errors[] = 'Сорт винограда обязателен';
if ($alcohol <= 0 || $alcohol > 25) $errors[] = 'Крепость должна быть от 0 до 25%';
if (empty($description)) $errors[] = 'Описание обязательно';
if (empty($pairing)) $errors[] = 'Гастрономические сочетания обязательны';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'error' => implode(', ', $errors)]);
    exit;
}

$wines = loadData('wine.json');
$found = false;
$oldImage = null;

foreach ($wines as $key => $item) {
    if ($item['id'] === $id) {
        $oldImage = $item['image'] ?? 'wine_placeholder.jpg';
        $wines[$key]['name'] = htmlspecialchars($name);
        $wines[$key]['price'] = $price;
        $wines[$key]['type'] = htmlspecialchars($type);
        $wines[$key]['region'] = htmlspecialchars($region);
        $wines[$key]['vintage'] = $vintage;
        $wines[$key]['grape'] = htmlspecialchars($grape);
        $wines[$key]['alcohol'] = $alcohol;
        $wines[$key]['description'] = htmlspecialchars($description);
        $wines[$key]['pairing'] = htmlspecialchars($pairing);
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $newImage = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $newImage);
            if ($oldImage !== 'wine_placeholder.jpg' && file_exists($uploadDir . $oldImage)) {
                unlink($uploadDir . $oldImage);
            }
            $wines[$key]['image'] = $newImage;
        }
        
        $found = true;
        break;
    }
}

if (!$found) {
    echo json_encode(['success' => false, 'error' => 'Вино не найдено']);
    exit;
}

saveData('wine.json', $wines);
echo json_encode(['success' => true]);
?>