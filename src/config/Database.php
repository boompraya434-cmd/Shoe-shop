<?php

class Database
{
    private static ?PDO $connection = null;

    public static function connect(): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3308';
        $name = getenv('DB_NAME') ?: 'shoes_shop';
        $user = getenv('DB_USER') ?: 'admin';
        $password = getenv('DB_PASSWORD') ?: 'admin123';

        self::$connection = new PDO(
            "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
            $user,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );

        return self::$connection;
    }

    public static function initialize(): void
    {
        $db = self::connect();

        $ensureColumn = static function (PDO $db, string $table, string $column, string $definition): void {
            $tableExists = $db->prepare("
                SELECT COUNT(*)
                FROM information_schema.TABLES
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = ?
            ");
            $tableExists->execute([$table]);
            if ((int) $tableExists->fetchColumn() === 0) {
                return;
            }
            $exists = $db->prepare("
                SELECT COUNT(*)
                FROM information_schema.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = ?
                  AND COLUMN_NAME = ?
            ");
            $exists->execute([$table, $column]);
            if ((int) $exists->fetchColumn() === 0) {
                $db->exec("ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}");
            }
        };
        $tableExists = static function (PDO $db, string $table): bool {
            $exists = $db->prepare("
                SELECT COUNT(*)
                FROM information_schema.TABLES
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = ?
            ");
            $exists->execute([$table]);
            return (int) $exists->fetchColumn() > 0;
        };

        $legacySchema = false;
        foreach ([
            ['users', 'fullname'],
            ['orders', 'total_price'],
            ['order_items', 'price_at_purchase'],
        ] as [$table, $column]) {
            $oldColumn = $db->prepare("
                SELECT COUNT(*)
                FROM information_schema.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = ?
                  AND COLUMN_NAME = ?
            ");
            $oldColumn->execute([$table, $column]);
            if ((int) $oldColumn->fetchColumn() > 0) {
                $legacySchema = true;
                break;
            }
        }

        // Migrate only once for databases created by an older schema.
        if ($legacySchema && $tableExists($db, 'users')) {
            $ensureColumn($db, 'users', 'name', "VARCHAR(100) NULL AFTER `id`");
            $columnExists = $db->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'fullname'");
            $columnExists->execute();
            if ((int) $columnExists->fetchColumn() > 0) {
                $db->exec("UPDATE users SET name = COALESCE(fullname, email, 'ผู้ใช้งาน') WHERE name IS NULL OR name = ''");
            } else {
                $db->exec("UPDATE users SET name = COALESCE(email, 'ผู้ใช้งาน') WHERE name IS NULL OR name = ''");
            }
            $db->exec("ALTER TABLE users MODIFY name VARCHAR(100) NOT NULL");
            $columnExists = $db->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'username'");
            $columnExists->execute();
            if ((int) $columnExists->fetchColumn() > 0) {
                $db->exec("ALTER TABLE users MODIFY username VARCHAR(50) NOT NULL DEFAULT ''");
            }
            $columnExists = $db->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'fullname'");
            $columnExists->execute();
            if ((int) $columnExists->fetchColumn() > 0) {
                $db->exec("ALTER TABLE users MODIFY fullname VARCHAR(100) NOT NULL DEFAULT ''");
            }
            $indexExists = $db->prepare("SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND INDEX_NAME = 'username'");
            $indexExists->execute();
            if ((int) $indexExists->fetchColumn() > 0) {
                $db->exec("ALTER TABLE users DROP INDEX username");
            }
            $columnExists = $db->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'username'");
            $columnExists->execute();
            if ((int) $columnExists->fetchColumn() > 0) {
                $db->exec("ALTER TABLE users DROP COLUMN username");
            }
            $columnExists = $db->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'fullname'");
            $columnExists->execute();
            if ((int) $columnExists->fetchColumn() > 0) {
                $db->exec("ALTER TABLE users DROP COLUMN fullname");
            }
        }

        if ($legacySchema && $tableExists($db, 'products')) {
            $ensureColumn($db, 'products', 'category_id', "INT NULL");
            $db->exec("ALTER TABLE products MODIFY category_id INT NULL");
        }

        if ($legacySchema && $tableExists($db, 'orders')) {
            $ensureColumn($db, 'orders', 'customer_name', "VARCHAR(100) NULL");
            $ensureColumn($db, 'orders', 'customer_phone', "VARCHAR(30) NULL");
            $ensureColumn($db, 'orders', 'address', "TEXT NULL");
            $ensureColumn($db, 'orders', 'total', "DECIMAL(10,2) NULL");
            $columnExists = $db->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'total_price'");
            $columnExists->execute();
            if ((int) $columnExists->fetchColumn() > 0) {
                $db->exec("UPDATE orders SET total = COALESCE(total, total_price, 0)");
            } else {
                $db->exec("UPDATE orders SET total = COALESCE(total, 0)");
            }
            $db->exec("UPDATE orders SET customer_name = 'ลูกค้าเดิม' WHERE customer_name IS NULL OR customer_name = ''");
            $db->exec("UPDATE orders SET customer_phone = '-' WHERE customer_phone IS NULL OR customer_phone = ''");
            $db->exec("UPDATE orders SET address = '-' WHERE address IS NULL OR address = ''");
            $db->exec("ALTER TABLE orders MODIFY customer_name VARCHAR(100) NOT NULL");
            $db->exec("ALTER TABLE orders MODIFY customer_phone VARCHAR(30) NOT NULL");
            $db->exec("ALTER TABLE orders MODIFY address TEXT NOT NULL");
            $db->exec("ALTER TABLE orders MODIFY total DECIMAL(10,2) NOT NULL");
            $db->exec("ALTER TABLE orders MODIFY user_id INT NULL");
            $db->exec("ALTER TABLE orders MODIFY status VARCHAR(30) NOT NULL DEFAULT 'รออนุมัติ'");
            $columnExists = $db->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'orders' AND COLUMN_NAME = 'total_price'");
            $columnExists->execute();
            if ((int) $columnExists->fetchColumn() > 0) {
                $db->exec("ALTER TABLE orders DROP COLUMN total_price");
            }
        }

        if ($legacySchema && $tableExists($db, 'order_items')) {
            $ensureColumn($db, 'order_items', 'product_name', "VARCHAR(150) NULL");
            $db->exec("UPDATE order_items oi LEFT JOIN products p ON p.id = oi.product_id SET oi.product_name = COALESCE(p.name, 'สินค้าเดิม') WHERE oi.product_name IS NULL OR oi.product_name = ''");
            $db->exec("ALTER TABLE order_items MODIFY product_name VARCHAR(150) NOT NULL");
            $ensureColumn($db, 'order_items', 'price', "DECIMAL(10,2) NULL");
            $columnExists = $db->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'order_items' AND COLUMN_NAME = 'price_at_purchase'");
            $columnExists->execute();
            if ((int) $columnExists->fetchColumn() > 0) {
                $db->exec("UPDATE order_items SET price = COALESCE(price, price_at_purchase, 0)");
            } else {
                $db->exec("UPDATE order_items SET price = COALESCE(price, 0)");
            }
            $db->exec("ALTER TABLE order_items MODIFY price DECIMAL(10,2) NOT NULL");
            $columnExists = $db->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'order_items' AND COLUMN_NAME = 'price_at_purchase'");
            $columnExists->execute();
            if ((int) $columnExists->fetchColumn() > 0) {
                $db->exec("ALTER TABLE order_items DROP COLUMN price_at_purchase");
            }
        }

        $db->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(150) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                role VARCHAR(20) NOT NULL DEFAULT 'customer',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $db->exec("
            CREATE TABLE IF NOT EXISTS categories (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL
            )
        ");

        $db->exec("
            CREATE TABLE IF NOT EXISTS products (
                id INT AUTO_INCREMENT PRIMARY KEY,
                category_id INT NULL,
                name VARCHAR(150) NOT NULL,
                description TEXT,
                price DECIMAL(10,2) NOT NULL,
                stock INT NOT NULL DEFAULT 0,
                image VARCHAR(255),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
            )
        ");

        $db->exec("
            CREATE TABLE IF NOT EXISTS orders (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NULL,
                customer_name VARCHAR(100) NOT NULL,
                customer_phone VARCHAR(30) NOT NULL,
                address TEXT NOT NULL,
                total DECIMAL(10,2) NOT NULL,
                status VARCHAR(30) NOT NULL DEFAULT 'รออนุมัติ',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
            )
        ");

        $db->exec("
            CREATE TABLE IF NOT EXISTS order_items (
                id INT AUTO_INCREMENT PRIMARY KEY,
                order_id INT NOT NULL,
                product_id INT NULL,
                product_name VARCHAR(150) NOT NULL,
                size VARCHAR(20) NULL,
                price DECIMAL(10,2) NOT NULL,
                quantity INT NOT NULL,
                FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
                FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
            )
        ");
        $sizeColumn = $db->prepare("
            SELECT COUNT(*) FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'order_items' AND COLUMN_NAME = 'size'
        ");
        $sizeColumn->execute();
        if ((int) $sizeColumn->fetchColumn() === 0) {
            $db->exec("ALTER TABLE order_items ADD COLUMN size VARCHAR(20) NULL AFTER product_name");
        }

        $db->exec("
            CREATE TABLE IF NOT EXISTS product_sizes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                product_id INT NOT NULL,
                size VARCHAR(20) NOT NULL,
                stock INT NOT NULL DEFAULT 0,
                UNIQUE KEY unique_product_size (product_id, size),
                FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
            )
        ");

        if ((int) $db->query("SELECT COUNT(*) FROM categories")->fetchColumn() === 0) {
            $db->exec("INSERT INTO categories (name) VALUES ('รองเท้าผู้ชาย'), ('รองเท้าผู้หญิง'), ('รองเท้ากีฬา'), ('รองเท้าลำลอง')");
        }

        $admin = $db->prepare("SELECT id FROM users WHERE email = ?");
        $admin->execute(['admin@shoeshop.local']);
        if (!$admin->fetch()) {
            $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
            $stmt->execute(['ผู้ดูแลระบบ', 'admin@shoeshop.local', $adminPassword]);
        }

        if ((int) $db->query("SELECT COUNT(*) FROM products")->fetchColumn() === 0) {
            $products = [
                [1, 'Air Runner X1', 'รองเท้าวิ่งน้ำหนักเบา รองรับแรงกระแทกดี', 1890, 20, '👟'],
                [2, 'Urban Step Pink', 'รองเท้าแฟชั่นสไตล์เมือง สีชมพูสวยงาม', 1290, 15, '👟'],
                [3, 'Court Legend', 'รองเท้ากีฬาเอกลักษณ์ เหมาะสำหรับทุกกิจกรรม', 2490, 12, '🏀'],
                [4, 'Daily Comfort', 'รองเท้าลำลองนุ่มพิเศษ ใส่เดินทั้งวัน', 990, 30, '🥾'],
                [1, 'Street Black', 'รองเท้าสีดำคลาสสิก แมทช์ง่ายกับทุกชุด', 1590, 18, '👟'],
                [2, 'Cloud Walker', 'รองเท้าสีขาวสุดนุ่ม เหมือนเดินบนเมฆ', 1790, 10, '👟'],
            ];
            $stmt = $db->prepare("INSERT INTO products (category_id, name, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)");
            foreach ($products as $product) {
                $stmt->execute($product);
            }
        }

        $missingSizes = $db->query("SELECT COUNT(*) FROM product_sizes")->fetchColumn();
        if ((int) $missingSizes === 0) {
            $insertSize = $db->prepare("INSERT IGNORE INTO product_sizes (product_id, size, stock) VALUES (?, ?, ?)");
            $allProducts = $db->query("SELECT id, stock FROM products")->fetchAll();
            foreach ($allProducts as $product) {
                foreach (['36', '37', '38', '39', '40', '41', '42', '43'] as $size) {
                    $insertSize->execute([$product['id'], $size, (int) $product['stock']]);
                }
            }
        }
    }
}