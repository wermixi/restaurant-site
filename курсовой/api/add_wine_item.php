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
$type = trim($_POST['type'] ?? '');
$region = trim($_POST['region'] ?? '');
$vintage = intval($_POST['vintage'] ?? 0);
$grape = trim($_POST['grape'] ?? '');
$alcohol = floatval($_POST['alcohol'] ?? 0);
$description = trim($_POST['description'] ?? '');
$pairing = trim($_POST['pairing'] ?? '');

$errors = [];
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

$imageName = 'wine_placeholder.jpg';
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $imageName = uniqid() . '.' . $ext;
    move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
}

$wines = loadData('wine.json');
$newWine = [
    'id' => generateNewId($wines),
    'name' => htmlspecialchars($name),
    'price' => $price,
    'type' => htmlspecialchars($type),
    'region' => htmlspecialchars($region),
    'vintage' => $vintage,
    'grape' => htmlspecialchars($grape),
    'alcohol' => $alcohol,
    'description' => htmlspecialchars($description),
    'pairing' => htmlspecialchars($pairing),
    'image' => $imageName
];
$wines[] = $newWine;
saveData('wine.json', $wines);

echo json_encode(['success' => true, 'item' => $newWine]);
?>