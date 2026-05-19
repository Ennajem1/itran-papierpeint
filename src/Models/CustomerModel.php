<?php
// src/Models/CustomerModel.php

class CustomerModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findByEmail(string $email): ?array {
        $stmt = $this->db->query("SELECT * FROM customers WHERE email = ? LIMIT 1", [$email]);
        return $stmt->fetch() ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->query("SELECT * FROM customers WHERE id = ? LIMIT 1", [$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int {
        $this->db->query(
            "INSERT INTO customers (email, password_hash, first_name, last_name, phone, city,
             customer_type, preferred_lang, newsletter, is_active, email_verified)
             VALUES (?,?,?,?,?,?,?,?,?,1,0)",
            [
                $data['email'],
                password_hash($data['password'], PASSWORD_BCRYPT),
                $data['first_name'],
                $data['last_name'],
                $data['phone'] ?? null,
                $data['city'] ?? null,
                $data['customer_type'] ?? 'b2c',
                Lang::current(),
                (int)($data['newsletter'] ?? 0),
            ]
        );
        return (int)$this->db->getConnection()->lastInsertId();
    }

    public function update(int $id, array $data): void {
        $sets   = [];
        $params = [];

        $allowed = ['first_name', 'last_name', 'phone', 'city', 'address', 'whatsapp', 'newsletter', 'preferred_lang'];
        foreach ($allowed as $field) {
            if (array_key_exists($field, $data)) {
                $sets[]   = "{$field} = ?";
                $params[] = $data[$field];
            }
        }

        if (empty($sets)) return;

        $params[] = $id;
        $this->db->query("UPDATE customers SET " . implode(', ', $sets) . " WHERE id = ?", $params);
    }

    public function updatePassword(int $id, string $newPassword): void {
        $this->db->query(
            "UPDATE customers SET password_hash = ? WHERE id = ?",
            [password_hash($newPassword, PASSWORD_BCRYPT), $id]
        );
    }

    public function getOrders(int $customerId): array {
        return $this->db->query(
            "SELECT * FROM orders WHERE customer_id = ? ORDER BY created_at DESC",
            [$customerId]
        )->fetchAll();
    }

    public function getOrderWithItems(int $orderId, int $customerId): ?array {
        $order = $this->db->query(
            "SELECT * FROM orders WHERE id = ? AND customer_id = ? LIMIT 1",
            [$orderId, $customerId]
        )->fetch();

        if (!$order) return null;

        $order['items'] = $this->db->query(
            "SELECT * FROM order_items WHERE order_id = ?",
            [$orderId]
        )->fetchAll();

        return $order;
    }

    public function emailExists(string $email): bool {
        return (bool)$this->db->query(
            "SELECT id FROM customers WHERE email = ?", [$email]
        )->fetch();
    }
}
