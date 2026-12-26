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

    public function paginate(?int $categoryId, string $search, ?float $minPrice, ?float $maxPrice, string $sort, int $page, int $perPage): array
    {
        $where = [];
        $params = [];
        if ($categoryId) {
            $where[] = 'p.category_id = ?';
            $params[] = $categoryId;
        }
        if ($search !== '') {
            $where[] = '(p.name LIKE ? OR p.description LIKE ?)';
            $params[] = '%' . $search . '%';
            $params[] = '%' . $search . '%';
        }
        if ($minPrice !== null) {
            $where[] = 'p.price >= ?';
            $params[] = $minPrice;
        }
        if ($maxPrice !== null) {
            $where[] = 'p.price <= ?';
            $params[] = $maxPrice;
        }
        $sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM products p $sqlWhere");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);

        $orderBy = match ($sort) {
            'price-low' => 'p.price ASC',
            'price-high' => 'p.price DESC',
            'name' => 'p.name ASC',
            default => 'p.id DESC',
        };
        $stmt = $this->db->prepare("
            SELECT p.*, c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            $sqlWhere
            ORDER BY $orderBy
            LIMIT ? OFFSET ?
        ");
        $position = 1;
        foreach ($params as $param) {
            $stmt->bindValue($position++, $param, is_int($param) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue($position++, $perPage, PDO::PARAM_INT);
        $stmt->bindValue($position, ($page - 1) * $perPage, PDO::PARAM_INT);
        $stmt->execute();
        return [
            'items' => $stmt->fetchAll(),
            'total' => $total,
            'pages' => $pages,
        ];
    }

    public function createCategory(string $name): bool
    {
        $stmt = $this->db->prepare("INSERT INTO categories (name) VALUES (?)");
        return $stmt->execute([$name]);
    }

    public function updateCategory(int $id, string $name): bool
    {
        $stmt = $this->db->prepare("UPDATE categories SET name=? WHERE id=?");
        return $stmt->execute([$name, $id]);
    }

    public function deleteCategory(int $id): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM products WHERE category_id=?");
        $stmt->execute([$id]);
        if ((int) $stmt->fetchColumn() > 0) {
            return false;
        }
        $delete = $this->db->prepare("DELETE FROM categories WHERE id=?");
        return $delete->execute([$id]);
    }
}
