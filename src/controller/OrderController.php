<?php

class OrderController extends BaseController
{
    public function checkout(): void
    {
        $this->requireLogin();
        if (empty($_SESSION['cart'])) {
            $this->redirect('cart');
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
                try {
                    $orderId = $this->orderModel->create($customer, $_SESSION['cart'], (int) $cartTotal);
                    $_SESSION['cart'] = [];
                    $this->flash('success', 'สั่งซื้อสินค้าสำเร็จ');
                    $this->redirect('order-detail&id=' . $orderId);
                } catch (Throwable $exception) {
                    $error = 'ไม่สามารถสั่งซื้อได้: ' . $exception->getMessage();
                }
            }
        }
        $this->render(__DIR__ . '/../view/public/user/checkout.php', [
            'cartTotal' => $cartTotal,
            'error' => $error,
        ]);
    }

    public function list(): void
    {
        $this->requireLogin();
        $orders = $this->isAdmin()
            ? $this->orderModel->getAll()
            : $this->orderModel->getByUser((int) $_SESSION['user']['id']);
        $this->render(__DIR__ . '/../view/public/user/orders.php', ['orders' => $orders]);
    }

    public function detail(): void
    {
        $this->requireLogin();
        $order = $this->orderModel->find((int) ($_GET['id'] ?? 0));
        if (!$order || (!$this->isAdmin() && (int) $order['user_id'] !== (int) $_SESSION['user']['id'])) {
            $this->notFound();
        }
        $this->render(__DIR__ . '/../view/public/user/order-detail.php', ['order' => $order]);
    }

    private function notFound(): never
    {
        http_response_code(404);
        $this->render(__DIR__ . '/../view/public/404.php', []);
        exit;
    }
}
