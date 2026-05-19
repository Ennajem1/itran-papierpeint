<?php
// src/Controllers/Admin/InquiriesController.php

namespace Admin;

class InquiriesController {
    private $db;

    public function __construct() {
        $this->db = \Database::getInstance();
        $this->requireAdmin();
    }

    public function index(): void {
        $status = $_GET['status'] ?? '';
        $where  = $status ? "WHERE status = ?" : '';
        $params = $status ? [$status] : [];

        $inquiries = $this->db->query(
            "SELECT * FROM inquiries {$where} ORDER BY created_at DESC LIMIT 100",
            $params
        )->fetchAll();

        $title = 'Messages | Admin Itran Papier Peint';
        ob_start();
        require \BASE_PATH . '/src/Views/pages/admin/inquiries.php';
        $content = ob_get_clean();
        require \BASE_PATH . '/src/Views/layouts/admin.php';
    }

    public function markRead(): void {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $this->db->query("UPDATE inquiries SET status = 'read' WHERE id = ?", [$id]);
        }
        header('Location: /admin/messages'); exit;
    }

    public function reply(): void {
        $id    = (int)($_POST['id'] ?? 0);
        $reply = strip_tags(trim($_POST['reply'] ?? ''));
        if ($id && $reply) {
            $this->db->query(
                "UPDATE inquiries SET admin_reply = ?, status = 'replied' WHERE id = ?",
                [$reply, $id]
            );
        }
        header('Location: /admin/messages?replied=1'); exit;
    }

    private function requireAdmin(): void {
        if (empty($_SESSION['admin_id'])) {
            header('Location: /admin/connexion'); exit;
        }
    }
}
