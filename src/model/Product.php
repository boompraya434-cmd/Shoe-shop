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
        $perPage = max(1, (int) $perPage);
        $offset = ($page - 1) * $perPage;
        $stmt = $this->db->prepare("
            SELECT p.*, c.name AS category_name
            FROM products p
            LEFT JOIN categories c ON c.id = p.category_id
            $sqlWhere
            ORDER BY $orderBy
            LIMIT $perPage OFFSET $offset
        ");
        $stmt->execute($params);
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

    public function variants(int $productId): array
    {
        $stmt = $this->db->prepare("
            SELECT id, size, stock
            FROM product_sizes
            WHERE product_id=? AND stock > 0
            ORDER BY CAST(size AS UNSIGNED), size
        ");
        $stmt->execute([$productId]);
        $variants = $stmt->fetchAll();
        if ($variants) {
            return $variants;
        }

        $product = $this->find($productId);
        if (!$product || (int) $product['stock'] <= 0) {
            return [];
        }
        return array_map(
            static fn(string $size): array => ['id' => 0, 'size' => $size, 'stock' => (int) $product['stock']],
            ['36', '37', '38', '39', '40', '41', '42', '43']
        );
    }

    public function findVariant(int $variantId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT ps.*, p.name, p.price, p.image
            FROM product_sizes ps
            JOIN products p ON p.id = ps.product_id
            WHERE ps.id=?
        ");
        $stmt->execute([$variantId]);
        return $stmt->fetch() ?: null;
    }

    public function findVariantBySize(int $productId, string $size): ?array
    {
        $stmt = $this->db->prepare("
            SELECT ps.*, p.name, p.price, p.image
            FROM product_sizes ps
            JOIN products p ON p.id = ps.product_id
            WHERE ps.product_id=? AND ps.size=? AND ps.stock > 0
        ");
        $stmt->execute([$productId, $size]);
        return $stmt->fetch() ?: null;
    }

    public function saveSizes(int $productId, array $sizes, int $stockPerSize): void
    {
        $delete = $this->db->prepare("DELETE FROM product_sizes WHERE product_id=?");
        $delete->execute([$productId]);

        $stmt = $this->db->prepare("
            INSERT INTO product_sizes (product_id, size, stock)
            VALUES (?, ?, ?)
        ");
        foreach ($sizes as $size) {
            $size = trim((string) $size);
            if ($size !== '') {
                $stmt->execute([$productId, $size, max(0, $stockPerSize)]);
            }
        }
    }
}
