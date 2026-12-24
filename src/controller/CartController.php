<?php

class CartController extends BaseController
{
    public function view(): void
    {
        $cartTotal = array_sum(array_map(
            static fn(array $item): float => $item['price'] * $item['quantity'],
            $_SESSION['cart'] ?? []
        ));
        $this->render(__DIR__ . '/../view/public/user/cart.php', ['cartTotal' => $cartTotal]);
    }

    public function add(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('cart');
        }
        $id = (int) ($_POST['id'] ?? 0);
        $quantity = max(1, (int) ($_POST['quantity'] ?? 1));
        $size = trim($_POST['size'] ?? '');
        $product = $this->productModel->find($id);
        if (!$product || (int) $product['stock'] < 1) {
            $this->flash('error', 'สินค้าหมดหรือไม่พบสินค้า');
            $this->redirect('cart');
        }

        $variant = null;
        $stock = (int) $product['stock'];
        if ($size !== '') {
            $variant = $this->productModel->findVariantBySize($id, $size);
            if (!$variant) {
                $this->flash('error', 'ไซส์นี้หมดหรือไม่มีในระบบ');
                $this->redirect('cart');
            }
            $stock = (int) $variant['stock'];
            $cartKey = $id . '-size-' . $size;
        } else {
            $cartKey = (string) $id;
        }

        $quantity = min($quantity, $stock);
        $current = (int) ($_SESSION['cart'][$cartKey]['quantity'] ?? 0);
        $_SESSION['cart'][$cartKey] = [
            'id' => (int) $product['id'],
            'variant_id' => $variant ? (int) $variant['id'] : 0,
            'size' => $size,
            'name' => $product['name'],
            'price' => (float) $product['price'],
            'quantity' => min($current + $quantity, $stock),
            'image' => $product['image'],
        ];
        $this->flash('success', 'เพิ่มสินค้าลงตะกร้าแล้ว');
        $this->redirect('cart');
    }

    public function update(): void
    {
        $cartKey = (string) ($_POST['cart_key'] ?? $_POST['id'] ?? '');
        $quantity = max(0, (int) ($_POST['quantity'] ?? 1));
        if ($quantity === 0) {
            unset($_SESSION['cart'][$cartKey]);
        } elseif (isset($_SESSION['cart'][$cartKey])) {
            $item = $_SESSION['cart'][$cartKey];
            $stock = 0;
            if (!empty($item['variant_id'])) {
                $variant = $this->productModel->findVariant((int) $item['variant_id']);
                $stock = $variant ? (int) $variant['stock'] : $quantity;
            } else {
                $product = $this->productModel->find((int) $item['id']);
                $stock = $product ? (int) $product['stock'] : $quantity;
            }
            $_SESSION['cart'][$cartKey]['quantity'] = min($quantity, $stock);
            if ((int) $_SESSION['cart'][$cartKey]['quantity'] === 0) {
                unset($_SESSION['cart'][$cartKey]);
            }
        }
        $this->redirect('cart');
    }

    public function remove(): void
    {
        $cartKey = (string) ($_GET['cart_key'] ?? $_GET['id'] ?? '');
        unset($_SESSION['cart'][$cartKey]);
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
