<?php
// src/Core/CSRF.php

class CSRF {
    private $session;

    public function __construct(Session $session) {
        $this->session = $session;
    }

    public function generateToken() {
        if (!$this->session->get('csrf_token')) {
            $this->session->set('csrf_token', bin2hex(random_bytes(32)));
        }
        return $this->session->get('csrf_token');
    }

    public function validateToken($token) {
        return hash_equals($this->session->get('csrf_token', ''), $token);
    }
}
