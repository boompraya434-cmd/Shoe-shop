<?php

abstract class BaseController
{
    public function __construct(
        protected PDO $db,
        protected User $userModel,
        protected Product $productModel,
        protected Order $orderModel
    ) {
    }

    protected function isAdmin(): bool
    {
        return ($_SESSION['user']['role'] ?? '') === 'admin';
    }

    protected function requireLogin(): void
    {
        if (!isset($_SESSION['user'])) {
            $_SESSION['flash'] = ['type' => 'warning', 'message' => 'กรุณาเข้าสู่ระบบก่อนดำเนินการ'];
            $isAdminEntry = strpos(str_replace('\\', '/', $_SERVER['PHP_SELF']), '/admin/') !== false;
            header('Location: ' . ($isAdminEntry ? '/index.php?r=login' : '?r=login'));
            exit;
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireLogin();
        if (!$this->isAdmin()) {
            $isAdminEntry = strpos(str_replace('\\', '/', $_SERVER['PHP_SELF']), '/admin/') !== false;
            header('Location: ' . ($isAdminEntry ? '/index.php?r=home' : '?r=home'));
            exit;
        }
    }

    protected function render(string $view, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../view/public/layout/header.php';
        require $view;
        require __DIR__ . '/../view/public/layout/footer.php';
    }

    protected function renderAdmin(string $view, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../view/admin/layout/header.php';
        require $view;
        require __DIR__ . '/../view/admin/layout/footer.php';
    }

    protected function redirect(string $route): never
    {
        header('Location: ?r=' . $route);
        exit;
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function cartCount(): int
    {
        return array_sum(array_column($_SESSION['cart'] ?? [], 'quantity'));
    }
}
