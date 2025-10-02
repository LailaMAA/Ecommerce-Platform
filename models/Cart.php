<?php
class Cart {
    private $db;

    public function __construct($db) {
        $this->db = $db;
        if (!isset($_SESSION)) {
            session_start();
        }
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function addToCart($product_id, $quantity) {
        $productModel = new Product($this->db);
        $product = $productModel->getById($product_id);

        if (!$product || !$product['actif']) {
            throw new Exception("Produit non trouvé ou non disponible.");
        }
        if ($product['stock'] < $quantity) {
            throw new Exception("Stock insuffisant pour ce produit.");
        }

        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = [
                'id' => $product['id'],
                'nom' => $product['nom'],
                'prix' => $product['prix'],
                'image' => $product['image'],
                'quantity' => $quantity
            ];
        }
        return ['success' => true, 'message' => 'Produit ajouté au panier !', 'cart_count' => $this->getItemCount()];
    }

    public function updateQuantity($product_id, $quantity) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
            return ['success' => true, 'message' => 'Produit retiré du panier.', 'cart_count' => $this->getItemCount()];
        }

        $productModel = new Product($this->db);
        $product = $productModel->getById($product_id);

        if (!$product || !$product['actif']) {
            throw new Exception("Produit non trouvé ou non disponible.");
        }
        if ($product['stock'] < $quantity) {
            throw new Exception("Stock insuffisant pour ce produit.");
        }

        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
            return ['success' => true, 'message' => 'Quantité mise à jour.', 'cart_count' => $this->getItemCount()];
        }
        throw new Exception("Produit non trouvé dans le panier.");
    }

    public function removeFromCart($product_id) {
        if (isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
            return ['success' => true, 'message' => 'Produit retiré du panier.', 'cart_count' => $this->getItemCount()];
        }
        throw new Exception("Produit non trouvé dans le panier.");
    }

    public function getCartItems() {
        $items = [];
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $items[] = $item;
            $total += $item['prix'] * $item['quantity'];
        }
        return ['items' => $items, 'total' => $total];
    }

    public function getItemCount() {
        $count = 0;
        foreach ($_SESSION['cart'] as $item) {
            $count += $item['quantity'];
        }
        return $count;
    }

    public function clearCart() {
        $_SESSION['cart'] = [];
    }
}
?>