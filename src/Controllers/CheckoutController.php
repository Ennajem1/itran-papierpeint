<?php
// src/Controllers/CheckoutController.php

class CheckoutController {
    private CartModel $cart;
    private OrderModel $orderModel;

    public function __construct() {
        global $session;
        $this->cart       = new CartModel($session);
        $this->orderModel = new OrderModel();
    }

    public function index() {
        $cartItems = $this->cart->getCart();

        if (empty($cartItems)) {
            header('Location: /panier');
            exit;
        }

        $subtotal = $this->cart->subtotal();
        $shipping = $this->cart->shipping();
        $total    = $this->cart->total();

        $title = 'Finaliser ma Commande | Itran Papier Peint';
        ob_start();
        require BASE_PATH . '/src/Views/pages/checkout.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }

    public function process() {
        $cartItems = $this->cart->getCart();
        if (empty($cartItems)) { header('Location: /panier'); exit; }

        // Basic validation
        $required = ['first_name','last_name','email','phone','address','city','payment_method'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                header('Location: /commande?error=missing_fields');
                exit;
            }
        }

        $orderData = [
            'customer_id'    => null,
            'first_name'     => strip_tags(trim($_POST['first_name'])),
            'last_name'      => strip_tags(trim($_POST['last_name'])),
            'email'          => filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL),
            'phone'          => strip_tags(trim($_POST['phone'])),
            'address'        => strip_tags(trim($_POST['address'])),
            'city'           => strip_tags(trim($_POST['city'])),
            'notes'          => strip_tags(trim($_POST['notes'] ?? '')),
            'payment_method' => 'cod',
            'subtotal'       => $this->cart->subtotal(),
            'shipping'       => $this->cart->shipping(),
            'total'          => $this->cart->total(),
            'items'          => $cartItems,
        ];

        if (!$orderData['email']) {
            header('Location: /commande?error=invalid_email');
            exit;
        }

        $orderId = $this->orderModel->create($orderData);

        // Get the actual order number
        $stmt = Database::getInstance()->query("SELECT order_number FROM orders WHERE id = ?", [$orderId]);
        $orderNumber = $stmt->fetchColumn();

        $this->cart->clear();

        // Send confirmation email
        try {
            $order = Database::getInstance()->query(
                "SELECT * FROM orders WHERE id = ?", [$orderId]
            )->fetch();
            $items = (new OrderModel())->getItems($orderId);
            $mailer = new Mailer();
            $mailer->sendOrderConfirmation($order, $items);
        } catch (\Throwable $e) { /* non-blocking */ }

        header('Location: /commande/confirmation/' . $orderNumber);
        exit;
    }
}
