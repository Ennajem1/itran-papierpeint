<?php
// src/Controllers/Admin/OrdersController.php

namespace Admin;

class OrdersController {
    private $db;

    public function __construct() {
        $this->db = \Database::getInstance();
        $this->requireAdmin();
    }

    public function index(): void {
        $page    = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $offset  = ($page - 1) * $perPage;
        $status  = $_GET['status'] ?? '';

        $where  = $status ? "WHERE status = ?" : '';
        $params = $status ? [$status, $perPage, $offset] : [$perPage, $offset];

        $orders = $this->db->query(
            "SELECT * FROM orders {$where} ORDER BY created_at DESC LIMIT ? OFFSET ?",
            $params
        )->fetchAll();

        $total = (int)$this->db->query(
            "SELECT COUNT(*) FROM orders " . ($status ? "WHERE status = ?" : ''),
            $status ? [$status] : []
        )->fetchColumn();

        $pages  = ceil($total / $perPage);
        $title  = 'Commandes | Admin Itran Papier Peint';
        ob_start();
        require \BASE_PATH . '/src/Views/pages/admin/orders.php';
        $content = ob_get_clean();
        require \BASE_PATH . '/src/Views/layouts/admin.php';
    }

    public function show(string $orderNumber): void {
        $order = $this->db->query(
            "SELECT * FROM orders WHERE order_number = ? LIMIT 1", [$orderNumber]
        )->fetch();

        if (!$order) { header('Location: /admin/commandes'); exit; }

        $order['items'] = $this->db->query(
            "SELECT oi.*, p.name_fr, pi.filename AS image
             FROM order_items oi
             LEFT JOIN products p ON p.id = oi.product_id
             LEFT JOIN product_images pi ON pi.product_id = oi.product_id AND pi.is_primary = 1
             WHERE oi.order_id = ?",
            [$order['id']]
        )->fetchAll();

        $title = "Commande #{$order['order_number']} | Admin";
        ob_start();
        require \BASE_PATH . '/src/Views/pages/admin/order-detail.php';
        $content = ob_get_clean();
        require \BASE_PATH . '/src/Views/layouts/admin.php';
    }

    public function updateStatus(): void {
        $id     = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $allowed = ['pending','confirmed','processing','shipped','delivered','cancelled','refunded'];

        if ($id && in_array($status, $allowed)) {
            $this->db->query("UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?", [$status, $id]);
        }

        $orderNumber = $_POST['order_number'] ?? '';
        header('Location: /admin/commandes/' . $orderNumber . '?updated=1'); exit;
    }

    private function requireAdmin(): void {
        if (empty($_SESSION['admin_id'])) {
            header('Location: /admin/connexion'); exit;
        }
    }
}
