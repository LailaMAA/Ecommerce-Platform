<?php
class OrderController {
    private $db;
    private $order;
    private $cart;

    public function __construct($db) {
        $this->db = $db;
        $this->order = new Order($db);
        $this->cart = new Cart($db);
        if (!isset($_SESSION)) {
            session_start();
        }
    }

    public function checkout() {
        $cartData = $this->cart->getCartItems();
        if (empty($cartData['items'])) {
            $_SESSION['error_message'] = "Votre panier est vide.";
            header('Location: index.php?page=cart');
            exit;
        }

        $this->loadView('orders/checkout', [
            'cartItems' => $cartData['items'],
            'total' => $cartData['total'],
            'page_title' => 'Finaliser ma commande'
        ]);
    }

    public function processOrder() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = [];
            $required_fields = ['nom_client', 'email_client', 'adresse_client', 'type_carte', 'numero_carte', 'expiry', 'cvv'];

            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    $errors[] = "Le champ " . str_replace('_', ' ', $field) . " est requis.";
                }
            }

            if (!filter_var($_POST['email_client'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = "L'email est invalide.";
            }

            if (!preg_match('/^[0-9\s]{13,19}$/', str_replace(' ', '', $_POST['numero_carte']))) {
                $errors[] = "Le numéro de carte est invalide.";
            }

            if (!preg_match('/^(0[1-9]|1[0-2])\/[0-9]{2}$/', $_POST['expiry'])) {
                $errors[] = "La date d'expiration est invalide.";
            }

            if (!preg_match('/^[0-9]{3,4}$/', $_POST['cvv'])) {
                $errors[] = "Le CVV est invalide.";
            }

            $cartData = $this->cart->getCartItems();
            if (empty($cartData['items'])) {
                $errors[] = "Votre panier est vide.";
            }

            if (!empty($errors)) {
                $_SESSION['form_errors'] = $errors;
                $_SESSION['form_data'] = $_POST;
                header('Location: index.php?page=checkout');
                exit;
            }

            try {
                $order_id = $this->order->create([
                    'nom_client' => $_POST['nom_client'],
                    'email_client' => $_POST['email_client'],
                    'adresse_client' => $_POST['adresse_client'],
                    'telephone_client' => $_POST['telephone_client'] ?? null,
                    'total' => $cartData['total'],
                    'type_carte' => $_POST['type_carte'],
                    'numero_carte' => $_POST['numero_carte']
                ], $cartData['items']);

                $this->cart->clearCart();
                $_SESSION['success_message'] = "Commande passée avec succès !";
                header("Location: index.php?page=confirmation&id=$order_id");
                exit;
            } catch (Exception $e) {
                $_SESSION['error_message'] = $e->getMessage();
                $_SESSION['form_data'] = $_POST;
                header('Location: index.php?page=checkout');
                exit;
            }
        }
    }

    public function confirmation() {
        $order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $order = $this->order->getById($order_id);

        if (!$order) {
            $_SESSION['error_message'] = "Commande non trouvée.";
            header('Location: index.php');
            exit;
        }

        $this->loadView('orders/confirmation', [
            'order' => $order,
            'page_title' => 'Confirmation de commande'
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