<?php
// src/Controllers/OrderController.php

class OrderController {
    private OrderModel $model;

    public function __construct() {
        $this->model = new OrderModel();
    }

    public function confirmation(string $token) {
        $order = $this->model->getByToken($token);

        if (!$order) {
            http_response_code(404);
            $title = 'Commande introuvable';
            ob_start(); echo '<div class="container section text-center"><h1>Commande introuvable</h1><a href="/" class="btn btn-primary">Retour à l\'accueil</a></div>';
            $content = ob_get_clean();
            require BASE_PATH . '/src/Views/layouts/main.php';
            return;
        }

        $orderItems = $this->model->getItems($order['id']);
        $title = 'Commande Confirmée #' . $order['order_number'] . ' | Itran Papier Peint';

        ob_start();
        require BASE_PATH . '/src/Views/pages/order-confirmation.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }
}
