<?php
session_start();
require_once '../includes/functions.php';
require_once '../includes/auth.php';

if (!isLoggedIn() || !isAdmin()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Доступ запрещен']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$price = floatval($_POST['price'] ?? 0);
$description = trim($_POST['description'] ?? '');
$category = $_POST['category'] ?? 'main';

$errors = [];
if (empty($name)) $errors[] = 'Название обязательно';
if ($price <= 0) $errors[] = 'Цена должна быть больше 0';
if (empty($description)) $errors[] = 'Описание обязательно';

if (!empty($errors)) {
    echo json_encode(['success' => false, 'error' => implode(', ', $errors)]);
    exit;
}

$imageName = 'placeholder.jpg';
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $imageName = uniqid() . '.' . $ext;
    move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
}

$menu = loadData('menu.json');
$newItem = [
    'id' => generateNewId($menu),
    'name' => htmlspecialchars($name),
    'price' => $price,
    'description' => htmlspecialchars($description),
    'category' => $category,
    'image' => $imageName
];
$menu[] = $newItem;
saveData('menu.json', $menu);

echo json_encode(['success' => true, 'item' => $newItem]);
?>