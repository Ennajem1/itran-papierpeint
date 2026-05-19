<?php
// src/Controllers/Admin/DashboardController.php

namespace Admin;

class DashboardController {
    private $db;

    public function __construct() {
        $this->db = \Database::getInstance();
        $this->requireAdmin();
    }

    public function index(): void {
        // Stats
        $stats = [
            'orders_today'   => (int)$this->db->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()")->fetchColumn(),
            'orders_total'   => (int)$this->db->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
            'revenue_today'  => (float)$this->db->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE DATE(created_at) = CURDATE() AND status != 'cancelled'")->fetchColumn(),
            'revenue_month'  => (float)$this->db->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE()) AND status != 'cancelled'")->fetchColumn(),
            'products_total' => (int)$this->db->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn(),
            'customers'      => (int)$this->db->query("SELECT COUNT(*) FROM customers")->fetchColumn(),
            'low_stock'      => (int)$this->db->query("SELECT COUNT(*) FROM products WHERE stock_qty <= 5 AND is_active = 1")->fetchColumn(),
            'pending_reviews'=> (int)$this->db->query("SELECT COUNT(*) FROM reviews WHERE is_approved = 0")->fetchColumn(),
            'new_inquiries'  => (int)$this->db->query("SELECT COUNT(*) FROM inquiries WHERE status = 'new'")->fetchColumn(),
        ];

        $recentOrders = $this->db->query(
            "SELECT o.*, CONCAT(o.shipping_first_name,' ',o.shipping_last_name) AS customer_name
             FROM orders o ORDER BY created_at DESC LIMIT 10"
        )->fetchAll();

        $recentInquiries = $this->db->query(
            "SELECT * FROM inquiries ORDER BY created_at DESC LIMIT 5"
        )->fetchAll();

        $title = 'Tableau de Bord | Admin Itran Papier Peint';
        ob_start();
        require \BASE_PATH . '/src/Views/pages/admin/dashboard.php';
        $content = ob_get_clean();
        require \BASE_PATH . '/src/Views/layouts/admin.php';
    }

    private function requireAdmin(): void {
        if (empty($_SESSION['admin_id'])) {
            header('Location: /admin/connexion'); exit;
        }
    }
}
