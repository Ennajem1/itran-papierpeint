<?php
// src/Controllers/Admin/BlogAdminController.php

namespace Admin;

class BlogAdminController {
    private $db;

    public function __construct() {
        $this->db = \Database::getInstance();
        $this->requireAdmin();
    }

    public function index(): void {
        $posts = $this->db->query(
            "SELECT * FROM blog_posts ORDER BY created_at DESC LIMIT 50"
        )->fetchAll();
        $title = 'Articles Blog | Admin Itran Papier Peint';
        ob_start();
        require \BASE_PATH . '/src/Views/pages/admin/blog.php';
        $content = ob_get_clean();
        require \BASE_PATH . '/src/Views/layouts/admin.php';
    }

    public function create(): void {
        $post  = null;
        $title = 'Nouvel Article | Admin';
        ob_start();
        require \BASE_PATH . '/src/Views/pages/admin/blog-form.php';
        $content = ob_get_clean();
        require \BASE_PATH . '/src/Views/layouts/admin.php';
    }

    public function edit(string $id): void {
        $post  = $this->db->query("SELECT * FROM blog_posts WHERE id = ?", [(int)$id])->fetch();
        if (!$post) { header('Location: /admin/blog'); exit; }
        $title = 'Modifier Article | Admin';
        ob_start();
        require \BASE_PATH . '/src/Views/pages/admin/blog-form.php';
        $content = ob_get_clean();
        require \BASE_PATH . '/src/Views/layouts/admin.php';
    }

    public function save(): void {
        $id    = (int)($_POST['id'] ?? 0);
        $title = strip_tags(trim($_POST['title_fr'] ?? ''));
        $slug  = $this->slugify($title);

        if (!$title) { header('Location: /admin/blog?error=validation'); exit; }

        $data = [
            'slug_fr'       => $slug,
            'title_fr'      => $title,
            'title_ar'      => strip_tags(trim($_POST['title_ar'] ?? '')),
            'title_en'      => strip_tags(trim($_POST['title_en'] ?? '')),
            'content_fr'    => trim($_POST['content_fr'] ?? ''),
            'excerpt_fr'    => strip_tags(trim($_POST['excerpt_fr'] ?? '')),
            'author'        => strip_tags(trim($_POST['author'] ?? 'Équipe Itran')),
            'category'      => strip_tags(trim($_POST['category'] ?? '')),
            'meta_title_fr' => strip_tags(trim($_POST['meta_title_fr'] ?? '')),
            'meta_desc_fr'  => strip_tags(trim($_POST['meta_desc_fr'] ?? '')),
            'reading_time'  => max(1, (int)($_POST['reading_time'] ?? 5)),
            'is_published'  => !empty($_POST['is_published']) ? 1 : 0,
            'published_at'  => !empty($_POST['is_published']) ? date('Y-m-d H:i:s') : null,
        ];

        // Handle image upload
        if (!empty($_FILES['featured_image']['tmp_name'])) {
            $filename = $this->uploadImage($_FILES['featured_image'], $slug);
            if ($filename) $data['featured_image'] = $filename;
        }

        if ($id > 0) {
            $sets   = []; $params = [];
            foreach ($data as $col => $val) { $sets[] = "{$col} = ?"; $params[] = $val; }
            $params[] = $id;
            $this->db->query("UPDATE blog_posts SET " . implode(', ', $sets) . " WHERE id = ?", $params);
        } else {
            $cols  = implode(', ', array_keys($data));
            $ph    = implode(', ', array_fill(0, count($data), '?'));
            $this->db->query("INSERT INTO blog_posts ({$cols}) VALUES ({$ph})", array_values($data));
        }

        header('Location: /admin/blog?saved=1'); exit;
    }

    public function delete(): void {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) $this->db->query("DELETE FROM blog_posts WHERE id = ?", [$id]);
        header('Location: /admin/blog?deleted=1'); exit;
    }

    private function uploadImage(array $file, string $slug): ?string {
        $uploadDir = \BASE_PATH . '/public/assets/img/blog/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $allowed) || $file['size'] > 5 * 1024 * 1024) return null;

        $filename = $slug . '-' . time() . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) return $filename;
        return null;
    }

    private function slugify(string $text): string {
        $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', $text);
        return trim($text, '-');
    }

    private function requireAdmin(): void {
        if (empty($_SESSION['admin_id'])) {
            header('Location: /admin/connexion'); exit;
        }
    }
}
