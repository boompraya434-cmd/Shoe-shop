<?php

class CartController extends BaseController
{
    public function view(): void
    {
        $cartTotal = array_sum(array_map(
            static fn(array $item): float => $item['price'] * $item['quantity'],
            $_SESSION['cart'] ?? []
        ));
        $this->render(__DIR__ . '/../view/user/cart.php', ['cartTotal' => $cartTotal]);
    }

    public function add(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('cart');
        }
        $id = (int) ($_POST['id'] ?? 0);
        $quantity = max(1, (int) ($_POST['quantity'] ?? 1));
        $product = $this->productModel->find($id);
        if (!$product || (int) $product['stock'] < 1) {
            $this->flash('error', 'สินค้าหมดหรือไม่พบสินค้า');
            $this->redirect('cart');
        }

        $quantity = min($quantity, (int) $product['stock']);
        $current = (int) ($_SESSION['cart'][$id]['quantity'] ?? 0);
        $_SESSION['cart'][$id] = [
            'id' => (int) $product['id'],
            'name' => $product['name'],
            'price' => (float) $product['price'],
            'quantity' => min($current + $quantity, (int) $product['stock']),
            'image' => $product['image'],
        ];
        $this->flash('success', 'เพิ่มสินค้าลงตะกร้าแล้ว');
        $this->redirect('cart');
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $quantity = max(0, (int) ($_POST['quantity'] ?? 1));
        if ($quantity === 0) {
            unset($_SESSION['cart'][$id]);
        } elseif (isset($_SESSION['cart'][$id])) {
            $product = $this->productModel->find($id);
            $stock = $product ? (int) $product['stock'] : $quantity;
            $_SESSION['cart'][$id]['quantity'] = min($quantity, $stock);
            if ((int) $_SESSION['cart'][$id]['quantity'] === 0) {
                unset($_SESSION['cart'][$id]);
            }
        }
        $this->redirect('cart');
    }

    public function remove(): void
    {
        unset($_SESSION['cart'][(int) ($_GET['id'] ?? 0)]);
        $this->flash('success', 'ลบสินค้าออกจากตะกร้าแล้ว');
        $this->redirect('cart');
    }

    public function count(): void
    {
        header('Content-Type: application/json');
        echo json_encode(['count' => $this->cartCount()], JSON_UNESCAPED_UNICODE);
        exit;
    }
}
