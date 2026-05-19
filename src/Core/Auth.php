<?php
// src/Core/Auth.php

class Auth {
    private $session;
    private $db;

    public function __construct(Session $session) {
        $this->session = $session;
        $this->db = Database::getInstance();
    }

    public function login($email, $password) {
        $stmt = $this->db->query("SELECT * FROM customers WHERE email = ?", [$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password_hash'])) {
            if ($user['is_active']) {
                $this->session->regenerate();
                $this->session->set('user_id', $user['id']);
                $this->session->set('customer_type', $user['customer_type']);
                
                // Update last login
                $this->db->query("UPDATE customers SET last_login = CURRENT_TIMESTAMP WHERE id = ?", [$user['id']]);
                return true;
            }
        }
        return false;
    }

    public function logout() {
        $this->session->remove('user_id');
        $this->session->remove('customer_type');
        $this->session->regenerate();
    }

    public function check() {
        return $this->session->get('user_id') !== null;
    }

    public function user() {
        if ($this->check()) {
            $stmt = $this->db->query("SELECT * FROM customers WHERE id = ?", [$this->session->get('user_id')]);
            return $stmt->fetch();
        }
        return null;
    }
}
