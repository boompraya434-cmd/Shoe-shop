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
            header('Location: ?r=login');
            exit;
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireLogin();
        if (!$this->isAdmin()) {
            header('Location: ?r=home');
            exit;
        }
    }

    protected function render(string $view, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../view/layout/header.php';
        require $view;
        require __DIR__ . '/../view/layout/footer.php';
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
