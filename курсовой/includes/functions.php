<?php
function loadData($filename) {
    $path = __DIR__ . '/../data/' . $filename;
    if (!file_exists($path)) return [];
    $json = file_get_contents($path);
    return json_decode($json, true);
}

function saveData($filename, $data) {
    $path = __DIR__ . '/../data/' . $filename;
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents($path, $json) !== false;
}

function getItemById($data, $id) {
    foreach ($data as $item) {
        if (isset($item['id']) && $item['id'] == $id) return $item;
    }
    return null;
}

function generateNewId($data) {
    if (empty($data)) return 1;
    $maxId = 0;
    foreach ($data as $item) {
        if (isset($item['id']) && $item['id'] > $maxId) $maxId = $item['id'];
    }
    return $maxId + 1;
}

function formatPrice($price) {
    return number_format($price, 0, '', ' ') . ' ₽';
}
?>