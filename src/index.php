<?php
session_start();

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/model/Users.php';
require_once __DIR__ . '/model/Product.php';
require_once __DIR__ . '/model/Order.php';

$route = $_GET['r'] ?? 'home';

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

$_SESSION['cart'] ??= [];

function isAdmin(): bool
{
    return ($_SESSION['user']['role'] ?? '') === 'admin';
}

function requireLogin(): void
{
    if (!isset($_SESSION['user'])) {
        header('Location: ?r=login');
        exit;
    }
}

function requireAdmin(): void
{
    requireLogin();
    if (!isAdmin()) {
        header('Location: ?r=home');
        exit;
    }
}

function cartCount(): int
{
    return array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
}

function render(string $view, array $data = []): void
{
    extract($data);
    require __DIR__ . '/view/layout/header.php';
    require $view;
    require __DIR__ . '/view/layout/footer.php';
}

switch ($route) {
    case 'register':
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            if ($name === '' || $email === '' || $password === '') {
                $error = 'กรุณากรอกข้อมูลให้ครบถ้วน';
            } elseif ($userModel->findByEmail($email)) {
                $error = 'อีเมลนี้มีผู้ใช้งานแล้ว';
            } elseif ($userModel->create($name, $email, $password)) {
                header('Location: ?r=login&registered=1');
                exit;
            } else {
                $error = 'ไม่สามารถสมัครสมาชิกได้';
            }
        }
        render(__DIR__ . '/view/auth/register.php', ['error' => $error]);
        break;

    case 'login':
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $account = $userModel->findByEmail($email);
            if ($account && password_verify($password, $account['password'])) {
                $_SESSION['user'] = [
                    'id' => (int) $account['id'],
                    'name' => $account['name'],
                    'email' => $account['email'],
                    'role' => $account['role'],
                ];
                header('Location: ?r=' . (isAdmin() ? 'admin' : 'home'));
                exit;
            }
            $error = 'อีเมลหรือรหัสผ่านไม่ถูกต้อง';
        }
        render(__DIR__ . '/view/auth/login.php', ['error' => $error]);
        break;

    case 'logout':
        session_destroy();
        header('Location: ?r=home');
        exit;

    case 'products':
        $categoryId = isset($_GET['category']) ? (int) $_GET['category'] : null;
        render(__DIR__ . '/view/user/products.php', [
            'products' => $productModel->getAll($categoryId),
            'categories' => $productModel->categories(),
            'categoryId' => $categoryId,
        ]);
        break;

    case 'product':
        $id = (int) ($_GET['id'] ?? 0);
        $product = $productModel->find($id);
        if (!$product) {
            http_response_code(404);
            echo 'ไม่พบสินค้า';
            break;
        }
        render(__DIR__ . '/view/user/product-detail.php', ['product' => $product]);
        break;

    case 'cart':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int) ($_POST['id'] ?? 0);
            $quantity = max(1, (int) ($_POST['quantity'] ?? 1));
            $product = $productModel->find($id);
            if ($product) {
                $quantity = min($quantity, (int) $product['stock']);
                if (isset($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id]['quantity'] = min(
                        $_SESSION['cart'][$id]['quantity'] + $quantity,
                        (int) $product['stock']
                    );
                } else {
                    $_SESSION['cart'][$id] = [
                        'id' => (int) $product['id'],
                        'name' => $product['name'],
                        'price' => (float) $product['price'],
                        'quantity' => $quantity,
                        'image' => $product['image'],
                    ];
                }
            }
            header('Location: ?r=cart');
            exit;
        }
        $cartTotal = array_sum(array_map(
            static fn(array $item): float => $item['price'] * $item['quantity'],
            $_SESSION['cart']
        ));
        render(__DIR__ . '/view/user/cart.php', ['cartTotal' => $cartTotal]);
        break;

    case 'cart-update':
        $id = (int) ($_POST['id'] ?? 0);
        $quantity = (int) ($_POST['quantity'] ?? 1);
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$id]);
        } elseif (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] = $quantity;
        }
        header('Location: ?r=cart');
        exit;

    case 'cart-remove':
        unset($_SESSION['cart'][(int) ($_GET['id'] ?? 0)]);
        header('Location: ?r=cart');
        exit;

    case 'checkout':
        requireLogin();
        if (empty($_SESSION['cart'])) {
            header('Location: ?r=cart');
            exit;
        }
        $error = '';
        $cartTotal = array_sum(array_map(
            static fn(array $item): float => $item['price'] * $item['quantity'],
            $_SESSION['cart']
        ));
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $customer = [
                'name' => trim($_POST['name'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'address' => trim($_POST['address'] ?? ''),
            ];
            if (in_array('', $customer, true)) {
                $error = 'กรุณากรอกข้อมูลการจัดส่งให้ครบ';
            } else {
                $orderId = $orderModel->create($customer, $_SESSION['cart'], (int) $cartTotal);
                $_SESSION['cart'] = [];
                header('Location: ?r=order-detail&id=' . $orderId);
                exit;
            }
        }
        render(__DIR__ . '/view/user/checkout.php', [
            'cartTotal' => $cartTotal,
            'error' => $error,
        ]);
        break;

    case 'orders':
        requireLogin();
        $orders = isAdmin()
            ? $orderModel->getAll()
            : $orderModel->getByUser((int) $_SESSION['user']['id']);
        render(__DIR__ . '/view/user/orders.php', ['orders' => $orders]);
        break;

    case 'order-detail':
        requireLogin();
        $order = $orderModel->find((int) ($_GET['id'] ?? 0));
        if (!$order || (!isAdmin() && (int) $order['user_id'] !== (int) $_SESSION['user']['id'])) {
            http_response_code(404);
            echo 'ไม่พบคำสั่งซื้อ';
            break;
        }
        render(__DIR__ . '/view/user/order-detail.php', ['order' => $order]);
        break;

    case 'admin':
        requireAdmin();
        render(__DIR__ . '/view/admin/dashboard.php', [
            'summary' => $orderModel->salesSummary(),
            'productCount' => count($productModel->getAll()),
            'userCount' => count($userModel->getAll()),
            'orders' => $orderModel->getAll(),
        ]);
        break;

    case 'admin-products':
        requireAdmin();
        render(__DIR__ . '/view/admin/products.php', [
            'products' => $productModel->getAll(),
            'categories' => $productModel->categories(),
        ]);
        break;

    case 'admin-product-save':
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'category_id' => (int) ($_POST['category_id'] ?? 0),
                'name' => trim($_POST['name'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'price' => (float) ($_POST['price'] ?? 0),
                'stock' => (int) ($_POST['stock'] ?? 0),
                'image' => trim($_POST['image'] ?? ''),
            ];
            $id = (int) ($_POST['id'] ?? 0);
            $id ? $productModel->update($id, $data) : $productModel->create($data);
        }
        header('Location: ?r=admin-products');
        exit;

    case 'admin-product-delete':
        requireAdmin();
        $productModel->delete((int) ($_GET['id'] ?? 0));
        header('Location: ?r=admin-products');
        exit;

    case 'admin-users':
        requireAdmin();
        render(__DIR__ . '/view/admin/users.php', ['users' => $userModel->getAll()]);
        break;

    case 'admin-orders':
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $orderModel->updateStatus(
                (int) ($_POST['id'] ?? 0),
                (string) ($_POST['status'] ?? 'รออนุมัติ')
            );
            header('Location: ?r=admin-orders');
            exit;
        }
        render(__DIR__ . '/view/admin/orders.php', ['orders' => $orderModel->getAll()]);
        break;

    case 'home':
    default:
        render(__DIR__ . '/view/user/home.php', [
            'products' => array_slice($productModel->getAll(), 0, 6),
            'categories' => $productModel->categories(),
        ]);
        break;
}