<?php
session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../model/Users.php';
require_once __DIR__ . '/../model/Product.php';
require_once __DIR__ . '/../model/Order.php';
require_once __DIR__ . '/../controller/BaseController.php';
require_once __DIR__ . '/../controller/AdminController.php';

if (!isset($_SESSION['user'])) {
    $_SESSION['flash'] = ['type' => 'warning', 'message' => 'กรุณาเข้าสู่ระบบก่อนเข้าระบบผู้ดูแล'];
    header('Location: /index.php?r=login');
    exit;
}

if (($_SESSION['user']['role'] ?? '') !== 'admin') {
    header('Location: /index.php?r=home');
    exit;
}

try {
    Database::initialize();
    $db = Database::connect();
    $userModel = new User($db);
    $productModel = new Product($db);
    $orderModel = new Order($db);
} catch (Throwable $exception) {
    http_response_code(500);
    echo '<h1>ไม่สามารถเชื่อมต่อฐานข้อมูลได้</h1>';
    echo '<p>' . htmlspecialchars($exception->getMessage()) . '</p>';
    exit;
}

$admin = new AdminController($db, $userModel, $productModel, $orderModel);
$route = $_GET['r'] ?? 'dashboard';

switch ($route) {
    case 'dashboard':
        $admin->dashboard();
        break;
    case 'products':
        $admin->products();
        break;
    case 'product-save':
        $admin->saveProduct();
        break;
    case 'product-delete':
        $admin->deleteProduct();
        break;
    case 'users':
        $admin->users();
        break;
    case 'orders':
        $admin->orders();
        break;
    case 'categories':
        $admin->categories();
        break;
    case 'category-delete':
        $admin->deleteCategory();
        break;
    default:
        http_response_code(404);
        require __DIR__ . '/../view/public/404.php';
        exit;
        break;
}
