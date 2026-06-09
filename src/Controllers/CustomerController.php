<?php
// src/Controllers/CustomerController.php

class CustomerController {
    private CustomerModel $model;
    private Auth $auth;

    public function __construct() {
        global $session;
        $this->model = new CustomerModel();
        $this->auth  = new Auth($session);
    }

    // ─── Login Page ───────────────────────────────────────────────────────────
    public function loginPage(): void {
        if ($this->auth->check()) { header('Location: /mon-compte'); exit; }

        $title = 'Connexion | ITRAN WALLS';
        $error = $_GET['error'] ?? null;
        ob_start();
        require BASE_PATH . '/src/Views/pages/account/login.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }

    // ─── Login POST ───────────────────────────────────────────────────────────
    public function login(): void {
        csrf_validate();
        global $session;
        $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            header('Location: /connexion?error=missing'); exit;
        }

        $auth = new Auth($session);
        if ($auth->login($email, $password)) {
            $redirect = $_SESSION['intended'] ?? '/mon-compte';
            unset($_SESSION['intended']);
            header('Location: ' . $redirect); exit;
        }

        header('Location: /connexion?error=invalid'); exit;
    }

    // ─── Register Page ────────────────────────────────────────────────────────
    public function registerPage(): void {
        if ($this->auth->check()) { header('Location: /mon-compte'); exit; }

        $title = 'Créer un Compte | ITRAN WALLS';
        $error = $_GET['error'] ?? null;
        ob_start();
        require BASE_PATH . '/src/Views/pages/account/register.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }

    // ─── Register POST ────────────────────────────────────────────────────────
    public function register(): void {
        csrf_validate();
        global $session;
        $firstName = strip_tags(trim($_POST['first_name'] ?? ''));
        $lastName  = strip_tags(trim($_POST['last_name'] ?? ''));
        $email     = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $password  = $_POST['password'] ?? '';
        $phone     = strip_tags(trim($_POST['phone'] ?? ''));
        $city      = strip_tags(trim($_POST['city'] ?? ''));

        if (!$firstName || !$lastName || !$email || strlen($password) < 8) {
            header('Location: /inscription?error=invalid'); exit;
        }

        if ($this->model->emailExists($email)) {
            header('Location: /inscription?error=email_taken'); exit;
        }

        $id = $this->model->create([
            'email'      => $email,
            'password'   => $password,
            'first_name' => $firstName,
            'last_name'  => $lastName,
            'phone'      => $phone,
            'city'       => $city,
            'newsletter' => !empty($_POST['newsletter']) ? 1 : 0,
        ]);

        // Auto-login after register
        $auth = new Auth($session);
        $auth->login($email, $password);

        // Send welcome email
        try {
            $mailer = new Mailer();
            $mailer->sendWelcome($email, $firstName);
        } catch (\Throwable $e) { /* non-blocking */ }

        header('Location: /mon-compte?welcome=1'); exit;
    }

    // ─── Logout ───────────────────────────────────────────────────────────────
    public function logout(): void {
        global $session;
        $auth = new Auth($session);
        $auth->logout();
        header('Location: /?logged_out=1'); exit;
    }

    // ─── Dashboard ────────────────────────────────────────────────────────────
    public function dashboard(): void {
        $this->requireAuth();
        $customer = $this->auth->user();
        $orders   = $this->model->getOrders($customer['id']);

        $title = 'Mon Compte | ITRAN WALLS';
        ob_start();
        require BASE_PATH . '/src/Views/pages/account/dashboard.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }

    // ─── Edit Profile ─────────────────────────────────────────────────────────
    public function profilePage(): void {
        $this->requireAuth();
        $customer = $this->auth->user();

        $title   = 'Modifier mon Profil | ITRAN WALLS';
        $success = $_GET['saved'] ?? false;
        $error   = $_GET['error'] ?? null;
        ob_start();
        require BASE_PATH . '/src/Views/pages/account/profile.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }

    public function profileSave(): void {
        $this->requireAuth();
        $customer = $this->auth->user();

        $this->model->update($customer['id'], [
            'first_name'     => strip_tags(trim($_POST['first_name'] ?? '')),
            'last_name'      => strip_tags(trim($_POST['last_name'] ?? '')),
            'phone'          => strip_tags(trim($_POST['phone'] ?? '')),
            'city'           => strip_tags(trim($_POST['city'] ?? '')),
            'address'        => strip_tags(trim($_POST['address'] ?? '')),
            'whatsapp'       => strip_tags(trim($_POST['whatsapp'] ?? '')),
            'newsletter'     => !empty($_POST['newsletter']) ? 1 : 0,
        ]);

        // Handle password change
        if (!empty($_POST['new_password']) && strlen($_POST['new_password']) >= 8) {
            $this->model->updatePassword($customer['id'], $_POST['new_password']);
        }

        header('Location: /mon-compte/profil?saved=1'); exit;
    }

    // ─── Order Detail ─────────────────────────────────────────────────────────
    public function orderDetail(string $orderNumber): void {
        $this->requireAuth();
        $customer = $this->auth->user();
        $db       = Database::getInstance();

        $order = $db->query(
            "SELECT * FROM orders WHERE order_number = ? AND customer_id = ? LIMIT 1",
            [$orderNumber, $customer['id']]
        )->fetch();

        if (!$order) {
            http_response_code(404);
            $title = '404 — Commande introuvable';
            ob_start(); include BASE_PATH . '/src/Views/pages/404.php'; $content = ob_get_clean();
            require BASE_PATH . '/src/Views/layouts/main.php'; return;
        }

        $order['items'] = $db->query(
            "SELECT * FROM order_items WHERE order_id = ?", [$order['id']]
        )->fetchAll();

        $title = "Commande #{$order['order_number']} | ITRAN WALLS";
        ob_start();
        require BASE_PATH . '/src/Views/pages/account/order-detail.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }

    // ─── Wishlist Page ────────────────────────────────────────────────────────
    public function wishlist(): void {
        $this->requireAuth();
        global $session;
        $wishlistIds = $session->get('wishlist') ?? [];
        $products    = [];

        if (!empty($wishlistIds)) {
            $lang = Lang::current();
            $placeholders = implode(',', array_fill(0, count($wishlistIds), '?'));
            $db = Database::getInstance();
            $products = $db->query(
                "SELECT p.*, pi.filename AS primary_image,
                        p.name_{$lang} AS name, p.slug_{$lang} AS slug
                 FROM products p
                 LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
                 WHERE p.id IN ({$placeholders}) AND p.is_active = 1",
                $wishlistIds
            )->fetchAll();
        }

        $title = 'Ma Liste de Souhaits | ITRAN WALLS';
        ob_start();
        require BASE_PATH . '/src/Views/pages/account/wishlist.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────
    private function requireAuth(): void {
        if (!$this->auth->check()) {
            $_SESSION['intended'] = $_SERVER['REQUEST_URI'];
            header('Location: /connexion'); exit;
        }
    }
}
