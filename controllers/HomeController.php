<?php
class HomeController {
    private $productModel;
    private $categoryModel;

    public function __construct($db) {
        $this->productModel = new Product($db);
        $this->categoryModel = new Category($db);
    }

    public function index() {
        $page_title = isset($_GET['search']) ? 'Résultats de recherche' : 'Nouveautés';
        $products = isset($_GET['search']) ? 
            $this->productModel->search($_GET['search']) : 
            $this->productModel->getAll();
        $categories = $this->categoryModel->getAll();

        $this->loadView('home/index', [
            'products' => $products,
            'categories' => $categories,
            'page_title' => $page_title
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