<?php
require_once 'app/models/ProductModel.php'; 
session_start();
$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// Xác định tên Controller (mặc định là DefaultController)
$controllerName = isset($url[0]) && $url[0] != '' ? ucfirst($url[0]) . 'Controller' : 'DefaultController';

// Xác định tên Action (mặc định là index)
$action = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';

// Kiểm tra xem file Controller có tồn tại không
if (!file_exists('app/controllers/' . $controllerName . '.php')) {
    die('Controller not found');
}

require_once 'app/controllers/' . $controllerName . '.php';
$controller = new $controllerName();

// Kiểm tra xem Action (hàm) có tồn tại trong Controller không
if (!method_exists($controller, $action)) {
    die('Action not found');
}

// Gọi Action và truyền các tham số còn lại
call_user_func_array([$controller, $action], array_slice($url, 2));