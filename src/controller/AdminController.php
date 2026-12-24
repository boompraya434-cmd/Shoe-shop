<?php

class AdminController extends BaseController
{
    public function dashboard(): void
    {
        $this->requireAdmin();
        $this->renderAdmin(__DIR__ . '/../view/admin/dashboard.php', [
            'summary' => $this->orderModel->salesSummary(),
            'productCount' => count($this->productModel->getAll()),
            'userCount' => count($this->userModel->getAll()),
            'dashboardOrders' => $this->orderModel->getAll(),
        ]);
    }

    public function products(): void
    {
        $this->requireAdmin();
        $this->renderAdmin(__DIR__ . '/../view/admin/products.php', [
            'products' => $this->productModel->getAll(),
            'categories' => $this->productModel->categories(),
        ]);
    }

    public function saveProduct(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $image = trim($_POST['image'] ?? '');
            if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] !== UPLOAD_ERR_NO_FILE) {
                $image = $this->uploadProductImage($_FILES['image_file']) ?: $image;
            }
            $data = [
                'category_id' => (int) ($_POST['category_id'] ?? 0),
                'name' => trim($_POST['name'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'price' => (float) ($_POST['price'] ?? 0),
                'stock' => (int) ($_POST['stock'] ?? 0),
                'image' => $image,
            ];
            $id = (int) ($_POST['id'] ?? 0);
            $success = $id
                ? $this->productModel->update($id, $data)
                : $this->productModel->create($data);
            if ($success) {
                $savedId = $id ?: (int) $this->db->lastInsertId();
                $sizes = array_filter(array_map(
                    'trim',
                    explode(',', (string) ($_POST['sizes'] ?? ''))
                ));
                if ($sizes) {
                    $this->productModel->saveSizes($savedId, $sizes, (int) $data['stock']);
                }
            }
            $this->flash($success ? 'success' : 'error', $success ? 'บันทึกสินค้าสำเร็จ' : 'ไม่สามารถบันทึกสินค้าได้');
        }
        $this->redirect('products');
    }

    public function deleteProduct(): void
    {
        $this->requireAdmin();
        $success = $this->productModel->delete((int) ($_GET['id'] ?? 0));
        $this->flash($success ? 'success' : 'error', $success ? 'ลบสินค้าสำเร็จ' : 'ไม่สามารถลบสินค้าได้');
        $this->redirect('products');
    }

    public function users(): void
    {
        $this->requireAdmin();
        $this->renderAdmin(__DIR__ . '/../view/admin/users.php', [
            'users' => $this->userModel->getAll(),
        ]);
    }

    public function orders(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $success = $this->orderModel->updateStatus(
                (int) ($_POST['id'] ?? 0),
                (string) ($_POST['status'] ?? 'รออนุมัติ')
            );
            $this->flash($success ? 'success' : 'error', $success ? 'อัปเดตสถานะสำเร็จ' : 'อัปเดตสถานะไม่สำเร็จ');
            $this->redirect('orders');
        }
        $this->renderAdmin(__DIR__ . '/../view/admin/orders.php', [
            'orders' => $this->orderModel->getAll(),
        ]);
    }

    public function categories(): void
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $id = (int) ($_POST['id'] ?? 0);
            $success = $name !== '' && ($id
                ? $this->productModel->updateCategory($id, $name)
                : $this->productModel->createCategory($name));
            $this->flash($success ? 'success' : 'error', $success ? 'บันทึกหมวดหมู่สำเร็จ' : 'ไม่สามารถบันทึกหมวดหมู่ได้');
            $this->redirect('categories');
        }
        $this->renderAdmin(__DIR__ . '/../view/admin/categories.php', [
            'categories' => $this->productModel->categories(),
        ]);
    }

    public function deleteCategory(): void
    {
        $this->requireAdmin();
        $id = (int) ($_GET['id'] ?? 0);
        $success = $this->productModel->deleteCategory($id);
        $this->flash($success ? 'success' : 'error', $success ? 'ลบหมวดหมู่สำเร็จ' : 'ไม่สามารถลบหมวดหมู่ที่มีสินค้าอยู่ได้');
        $this->redirect('categories');
    }

    private function uploadProductImage(array $file): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->flash('error', 'อัปโหลดรูปไม่สำเร็จ');
            return null;
        }
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $type = mime_content_type($file['tmp_name']);
        if (!isset($allowed[$type])) {
            $this->flash('error', 'อนุญาตเฉพาะไฟล์ JPG, PNG และ WebP');
            return null;
        }
        if ($file['size'] > 5 * 1024 * 1024) {
            $this->flash('error', 'ขนาดรูปต้องไม่เกิน 5 MB');
            return null;
        }
        $uploadDir = __DIR__ . '/../assets/uploads/products';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true)) {
            return null;
        }
        $filename = 'product-' . bin2hex(random_bytes(8)) . '.' . $allowed[$type];
        return move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename)
            ? 'assets/uploads/products/' . $filename
            : null;
    }
}
