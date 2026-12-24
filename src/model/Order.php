<?php

class Order
{
    public function __construct(private PDO $db)
    {
    }

    public function create(array $customer, array $cart, int $total): int
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare("
                INSERT INTO orders (user_id, customer_name, customer_phone, address, total)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $_SESSION['user']['id'] ?? null,
                $customer['name'],
                $customer['phone'],
                $customer['address'],
                $total,
            ]);
            $orderId = (int) $this->db->lastInsertId();

            $itemStmt = $this->db->prepare("
                INSERT INTO order_items (order_id, product_id, product_name, price, quantity)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stockStmt = $this->db->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
            foreach ($cart as $item) {
                $itemStmt->execute([$orderId, $item['id'], $item['name'], $item['price'], $item['quantity']]);
                $stockStmt->execute([$item['quantity'], $item['id'], $item['quantity']]);
                if ($stockStmt->rowCount() !== 1) {
                    throw new RuntimeException('สินค้า "' . $item['name'] . '" มีสต็อกไม่เพียงพอ');
                }
            }

            $this->db->commit();
            return $orderId;
        } catch (Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function getAll(): array
    {
        return $this->db->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll();
    }

    public function getByUser(int $userId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY id DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE id=?");
        $stmt->execute([$id]);
        $order = $stmt->fetch();
        if (!$order) {
            return null;
        }
        $itemStmt = $this->db->prepare("SELECT * FROM order_items WHERE order_id=?");
        $itemStmt->execute([$id]);
        $order['items'] = $itemStmt->fetchAll();
        return $order;
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare("UPDATE orders SET status=? WHERE id=?");
        return $stmt->execute([$status, $id]);
    }

    public function salesSummary(): array
    {
        $summary = $this->db->query("
            SELECT COUNT(*) AS order_count, COALESCE(SUM(total), 0) AS sales
            FROM orders
            WHERE status <> 'ยกเลิก'
        ")->fetch();
        $summary['paid'] = (int) $this->db->query("SELECT COUNT(*) FROM orders WHERE status='จัดส่งแล้ว'")->fetchColumn();
        return $summary;
    }
}
