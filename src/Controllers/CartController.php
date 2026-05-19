<?php
// src/Controllers/CartController.php

class CartController {
    private CartModel $cart;

    public function __construct() {
        global $session;
        $this->cart = new CartModel($session);
    }

    public function index() {
        $cartItems = $this->cart->getCart();
        $subtotal  = $this->cart->subtotal();
        $shipping  = $this->cart->shipping();
        $total     = $this->cart->total();

        $title = 'Mon Panier | Itran Papier Peint';
        ob_start();
        require BASE_PATH . '/src/Views/pages/cart.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }

    public function add() {
        $productId = (int)($_POST['product_id'] ?? 0);
        $quantity  = max(1, (int)($_POST['quantity'] ?? 1));
        $variantId = !empty($_POST['variant_id']) ? (int)$_POST['variant_id'] : null;

        if ($productId) {
            $this->cart->add($productId, $quantity, $variantId);
        }

        if (!empty($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'count' => $this->cart->count()]);
            exit;
        }

        header('Location: /panier');
        exit;
    }

    public function update() {
        $key      = $_POST['key'] ?? '';
        $quantity = (int)($_POST['quantity'] ?? 0);
        if ($key) $this->cart->update($key, $quantity);
        header('Location: /panier');
        exit;
    }

    public function remove() {
        $key = $_POST['key'] ?? '';
        if ($key) $this->cart->remove($key);
        header('Location: /panier');
        exit;
    }
}
