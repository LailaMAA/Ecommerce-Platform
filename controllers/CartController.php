<?php
class CartController {
    private $cart;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->cart = new Cart($db);
        if (!isset($_SESSION)) {
            session_start();
        }
    }

    public function index() {
        $cartData = $this->cart->getCartItems();
        $this->loadView('cart/index', [
            'cartItems' => $cartData['items'],
            'total' => $cartData['total'],
            'page_title' => 'Mon Panier'
        ]);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
                $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

                if ($product_id <= 0 || $quantity <= 0) {
                    throw new Exception("Données invalides.");
                }

                $result = $this->cart->addToCart($product_id, $quantity);
                if (isset($_POST['ajax']) && $_POST['ajax'] == '1') {
                    header('Content-Type: application/json');
                    echo json_encode($result);
                    exit;
                } else {
                    $_SESSION['success_message'] = $result['message'];
                    header('Location: index.php?page=cart');
                    exit;
                }
            } catch (Exception $e) {
                if (isset($_POST['ajax']) && $_POST['ajax'] == '1') {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
                    exit;
                } else {
                    $_SESSION['error_message'] = $e->getMessage();
                    header('Location: index.php');
                    exit;
                }
            }
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
                $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;

                if ($product_id <= 0) {
                    throw new Exception("Produit invalide.");
                }

                $result = $this->cart->updateQuantity($product_id, $quantity);
                if (isset($_POST['ajax']) && $_POST['ajax'] == '1') {
                    $cartData = $this->cart->getCartItems();
                    header('Content-Type: application/json');
                    echo json_encode(array_merge($result, ['new_total' => $cartData['total']]));
                    exit;
                } else {
                    $_SESSION['success_message'] = $result['message'];
                    header('Location: index.php?page=cart');
                    exit;
                }
            } catch (Exception $e) {
                if (isset($_POST['ajax']) && $_POST['ajax'] == '1') {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
                    exit;
                } else {
                    $_SESSION['error_message'] = $e->getMessage();
                    header('Location: index.php?page=cart');
                    exit;
                }
            }
        }
    }

    public function remove() {
        try {
            $product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            if ($product_id <= 0) {
                throw new Exception("Produit invalide.");
            }

            $result = $this->cart->removeFromCart($product_id);
            $_SESSION['success_message'] = $result['message'];
            header('Location: index.php?page=cart');
            exit;
        } catch (Exception $e) {
            $_SESSION['error_message'] = $e->getMessage();
            header('Location: index.php?page=cart');
            exit;
        }
    }

   private function loadView($view, $data = []) {
    extract($data);
    require_once __DIR__ . '/../views/layouts/header.php';
    require_once __DIR__ . '/../views/' . $view . '.php';
    require_once __DIR__ . '/../views/layouts/footer.php';
}
}
?>