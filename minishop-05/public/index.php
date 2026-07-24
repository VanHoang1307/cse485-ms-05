<?php
declare(strict_types=1);
session_start(); // Phải gọi đầu tiên để dùng Flash Session

$controllerName =$_GET['controller'] ?? 'category';
$action =$_GET['action'] ?? 'index';

// Whitelist bảo mật
$map = [     'category' => 'CategoryController', ];$allowedActions = ['index', 'create', 'edit', 'delete'];

// Kiểm tra xem controller và action có hợp lệ không
if (!isset($map[$controllerName]) || !in_array($action,$allowedActions)) {
    http_response_code(404);
    exit('Truy cập bị từ chối (Whitelist Blocked)');
}

require_once __DIR__ . '/../controllers/' . $map[$controllerName] . '.php';

$controller = new $map[$controllerName]();

if (!method_exists($controller,$action)) {
    http_response_code(404);
    exit('Action không tồn tại');
}

// Gọi action tương ứng
$controller->{$action}();