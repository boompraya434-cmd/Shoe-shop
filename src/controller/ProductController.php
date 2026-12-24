<?php

class ProductController extends BaseController
{
    public function home(): void
    {
        $this->render(__DIR__ . '/../view/public/user/home.php', [
            'products' => array_slice($this->productModel->getAll(), 0, 6),
            'categories' => $this->productModel->categories(),
        ]);
    }

    public function list(): void
    {
        $categoryId = isset($_GET['category']) ? (int) $_GET['category'] : null;
        $search = trim($_GET['search'] ?? '');
        $minPrice = isset($_GET['min']) && $_GET['min'] !== '' ? (float) $_GET['min'] : null;
        $maxPrice = isset($_GET['max']) && $_GET['max'] !== '' ? (float) $_GET['max'] : null;
        $sort = $_GET['sort'] ?? 'latest';
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result = $this->productModel->paginate(
            $categoryId,
            $search,
            $minPrice,
            $maxPrice,
            $sort,
            $page,
            9
        );
        $this->render(__DIR__ . '/../view/public/user/products.php', [
            'products' => $result['items'],
            'categories' => $this->productModel->categories(),
            'categoryId' => $categoryId,
            'search' => $search,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'sort' => $sort,
            'page' => $page,
            'pages' => $result['pages'],
            'total' => $result['total'],
        ]);
    }

    public function detail(): void
    {
        $product = $this->productModel->find((int) ($_GET['id'] ?? 0));
        if (!$product) {
            $this->notFound();
        }
        $sizes = $this->productModel->variants((int) $product['id']);
        $this->render(__DIR__ . '/../view/public/user/product-detail.php', [
            'product' => $product,
            'sizes' => $sizes,
        ]);
    }

    public function notFound(): never
    {
        http_response_code(404);
        $this->render(__DIR__ . '/../view/public/404.php', []);
        exit;
    }
}
