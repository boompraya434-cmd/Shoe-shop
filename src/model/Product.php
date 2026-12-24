<?php

class Product
{
    public function __construct(private PDO $db)
    {
    }

    public function getAll(?int $categoryId = null): array
    {
        if ($categoryId) {
            $stmt = $this->db->prepare("
                SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE p.category_id = ?
                ORDER BY p.id DESC
            ");
            $stmt->execute([$categoryId]);
            return $stmt->fetchAll();
        }

        return $this->db->query("
            SELECT p.*, c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            ORDER BY p.id DESC
        ")->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("INSERT INTO products (category_id, name, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['category_id'] ?: null,
            $data['name'],
            $data['description'],
            $data['price'],
            $data['stock'],
            $data['image'] ?: '👟',
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("UPDATE products SET category_id=?, name=?, description=?, price=?, stock=?, image=? WHERE id=?");
        return $stmt->execute([
            $data['category_id'] ?: null,
            $data['name'],
            $data['description'],
            $data['price'],
            $data['stock'],
            $data['image'] ?: '👟',
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function categories(): array
    {
        return $this->db->query("SELECT * FROM categories ORDER BY id")->fetchAll();
    }
}
