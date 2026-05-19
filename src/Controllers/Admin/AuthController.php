<?php
// src/Controllers/Admin/AuthController.php

namespace Admin;

class AuthController {
    public function loginPage(): void {
        if (!empty($_SESSION['admin_id'])) {
            header('Location: /admin/'); exit;
        }
        $error = $_GET['error'] ?? null;
        $title = 'Admin — Connexion | Itran Papier Peint';
        ob_start();
        require \BASE_PATH . '/src/Views/pages/admin/login.php';
        $content = ob_get_clean();
        require \BASE_PATH . '/src/Views/layouts/admin-auth.php';
    }

    public function login(): void {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Admin credentials from .env
        $adminUser = $_ENV['ADMIN_USER'] ?? 'admin';
        $adminPass = $_ENV['ADMIN_PASS'] ?? 'itran2025';

        if ($username === $adminUser && $password === $adminPass) {
            session_regenerate_id(true);
            $_SESSION['admin_id']   = 1;
            $_SESSION['admin_user'] = $username;
            header('Location: /admin/'); exit;
        }

        header('Location: /admin/connexion?error=invalid'); exit;
    }

    public function logout(): void {
        unset($_SESSION['admin_id'], $_SESSION['admin_user']);
        session_regenerate_id(true);
        header('Location: /admin/connexion'); exit;
    }
}
