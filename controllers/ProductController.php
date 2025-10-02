<?php
class ProductController {
    private $productModel;
    private $categoryModel;

    public function __construct($db) {
        $this->productModel = new Product($db);
        $this->categoryModel = new Category($db);
    }

    public function details() {
        $product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $product = $this->productModel->getById($product_id);
        $categories = $this->categoryModel->getAll();

        if (!$product) {
            header('Location: index.php?page=404');
            exit;
        }

        $this->loadView('products/details', [
            'product' => $product,
            'categories' => $categories,
            'page_title' => $product['nom']
        ]);
    }

    public function category() {
        $category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $current_category = $this->categoryModel->getById($category_id);
        $categories = $this->categoryModel->getAll();

        if (!$current_category) {
            header('Location: index.php?page=404');
            exit;
        }

        $products = $this->productModel->getByCategory($category_id);

        $this->loadView('products/category', [
            'products' => $products,
            'current_category' => $current_category,
            'categories' => $categories,
            'page_title' => $current_category['nom']
        ]);
    }

   private function loadView($view, $data = []) {
    extract($data);
    require_once __DIR__ . '/../views/layouts/header.php';
    require_once __DIR__ . '/../views/' . $view . '.php';
    require_once __DIR__ . '/../views/layouts/footer.php';
}
}
?>