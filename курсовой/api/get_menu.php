<?php
session_start();
require_once '../includes/functions.php';

$menu = loadData('menu.json');
header('Content-Type: application/json');
echo json_encode(['success' => true, 'menu' => $menu]);
?>