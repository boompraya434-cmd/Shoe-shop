<?php
session_start();
$_SESSION['cart'] ??= [];

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/model/Users.php';
require_once __DIR__ . '/model/Product.php';
require_once __DIR__ . '/model/Order.php';
require_once __DIR__ . '/controller/BaseController.php';
require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/controller/ProductController.php';
require_once __DIR__ . '/controller/CartController.php';
require_once __DIR__ . '/controller/OrderController.php';
require_once __DIR__ . '/controller/AdminController.php';

function isAdmin(): bool
{
    return ($_SESSION['user']['role'] ?? '') === 'admin';
}

function cartCount(): int
{
    return array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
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

$auth = new AuthController($db, $userModel, $productModel, $orderModel);
$products = new ProductController($db, $userModel, $productModel, $orderModel);
$cart = new CartController($db, $userModel, $productModel, $orderModel);
$orderController = new OrderController($db, $userModel, $productModel, $orderModel);
$adminController = new AdminController($db, $userModel, $productModel, $orderModel);
$route = $_GET['r'] ?? 'home';

switch ($route) {
    case 'register': $auth->register(); break;
    case 'login': $auth->login(); break;
    case 'logout': $auth->logout(); break;
    case 'profile': $auth->profile(); break;
    case 'products': $products->list(); break;
    case 'product': $products->detail(); break;
    case 'cart':
        $_SERVER['REQUEST_METHOD'] === 'POST' ? $cart->add() : $cart->view();
        break;
    case 'cart-update': $cart->update(); break;
    case 'cart-remove': $cart->remove(); break;
    case 'cart-count': $cart->count(); break;
    case 'checkout': $orderController->checkout(); break;
    case 'orders': $orderController->list(); break;
    case 'order-detail': $orderController->detail(); break;
    case 'admin': $adminController->dashboard(); break;
    case 'admin-products': $adminController->products(); break;
    case 'admin-product-save': $adminController->saveProduct(); break;
    case 'admin-product-delete': $adminController->deleteProduct(); break;
    case 'admin-users': $adminController->users(); break;
    case 'admin-orders': $adminController->orders(); break;
    case 'admin-categories': $adminController->categories(); break;
    case 'admin-category-delete': $adminController->deleteCategory(); break;
    case '404': $products->notFound(); break;
    case 'home':
    default:
        if ($route !== 'home') {
            $products->notFound();
        }
        $products->home();
        break;
}