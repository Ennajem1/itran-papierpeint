<?php
// src/Models/OrderModel.php

class OrderModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create(array $data): int {
        $orderNumber = 'IPP-' . date('Y') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);

        $this->db->query(
            "INSERT INTO orders (order_number, customer_id, status, payment_method, payment_status,
                subtotal, discount_amount, shipping_cost, total, coupon_code,
                shipping_first_name, shipping_last_name, shipping_email, shipping_phone,
                shipping_address, shipping_city, shipping_notes, lang, ip_address)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
            [
                $orderNumber,
                $data['customer_id'] ?? null,
                'pending',
                $data['payment_method'],
                'pending',
                $data['subtotal'],
                $data['discount'] ?? 0,
                $data['shipping'],
                $data['total'],
                $data['coupon'] ?? null,
                $data['first_name'],
                $data['last_name'],
                $data['email'],
                $data['phone'],
                $data['address'],
                $data['city'],
                $data['notes'] ?? null,
                Lang::current(),
                $_SERVER['REMOTE_ADDR'] ?? null,
            ]
        );

        $orderId = (int)$this->db->getConnection()->lastInsertId();

        foreach ($data['items'] as $item) {
            $this->db->query(
                "INSERT INTO order_items (order_id, product_id, variant_id, name, sku, price, quantity, total, room_data)
                 VALUES (?,?,?,?,?,?,?,?,?)",
                [
                    $orderId,
                    $item['product_id'],
                    $item['variant_id'] ?? null,
                    $item['name'],
                    $item['sku'],
                    $item['price'],
                    $item['quantity'],
                    $item['price'] * $item['quantity'],
                    !empty($item['room_data']) ? json_encode($item['room_data']) : null,
                ]
            );
        }

        return $orderId;
    }

    public function getByToken(string $token): ?array {
        $stmt = $this->db->query("SELECT * FROM orders WHERE order_number = ? LIMIT 1", [$token]);
        return $stmt->fetch() ?: null;
    }

    public function getItems(int $orderId): array {
        $stmt = $this->db->query("SELECT * FROM order_items WHERE order_id = ?", [$orderId]);
        return $stmt->fetchAll();
    }
}
