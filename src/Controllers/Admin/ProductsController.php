<?php
// src/Controllers/Admin/ProductsController.php

namespace Admin;

class ProductsController {
    private $db;

    public function __construct() {
        $this->db = \Database::getInstance();
        $this->requireAdmin();
    }

    public function index(): void {
        $page    = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $offset  = ($page - 1) * $perPage;
        $search  = strip_tags(trim($_GET['q'] ?? ''));

        $where  = $search ? "WHERE name_fr LIKE ?" : '';
        $params = $search ? ["%{$search}%", $perPage, $offset] : [$perPage, $offset];

        $products = $this->db->query(
            "SELECT p.*, pi.filename AS primary_image
             FROM products p
             LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
             {$where}
             ORDER BY p.created_at DESC LIMIT ? OFFSET ?",
            $params
        )->fetchAll();

        $total = (int)$this->db->query(
            "SELECT COUNT(*) FROM products " . ($search ? "WHERE name_fr LIKE ?" : ''),
            $search ? ["%{$search}%"] : []
        )->fetchColumn();

        $pages = ceil($total / $perPage);
        $title = 'Produits | Admin Itran Papier Peint';
        ob_start();
        require \BASE_PATH . '/src/Views/pages/admin/products.php';
        $content = ob_get_clean();
        require \BASE_PATH . '/src/Views/layouts/admin.php';
    }

    public function create(): void {
        $categories = $this->db->query("SELECT * FROM categories ORDER BY name_fr ASC")->fetchAll();
        $title = 'Nouveau Produit | Admin';
        $product = null;
        ob_start();
        require \BASE_PATH . '/src/Views/pages/admin/product-form.php';
        $content = ob_get_clean();
        require \BASE_PATH . '/src/Views/layouts/admin.php';
    }

    public function edit(string $id): void {
        $product    = $this->db->query("SELECT * FROM products WHERE id = ?", [(int)$id])->fetch();
        if (!$product) { header('Location: /admin/produits'); exit; }
        $categories = $this->db->query("SELECT * FROM categories ORDER BY name_fr ASC")->fetchAll();
        $images     = $this->db->query("SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order", [(int)$id])->fetchAll();
        $title = "Modifier Produit | Admin";
        ob_start();
        require \BASE_PATH . '/src/Views/pages/admin/product-form.php';
        $content = ob_get_clean();
        require \BASE_PATH . '/src/Views/layouts/admin.php';
    }

    public function save(): void {
        $id = (int)($_POST['id'] ?? 0);

        $data = [
            'name_fr'       => strip_tags(trim($_POST['name_fr'] ?? '')),
            'name_ar'       => strip_tags(trim($_POST['name_ar'] ?? '')),
            'name_en'       => strip_tags(trim($_POST['name_en'] ?? '')),
            'slug_fr'       => $this->slugify($_POST['name_fr'] ?? ''),
            'slug_ar'       => !empty($_POST['slug_ar']) ? $_POST['slug_ar'] : null,
            'slug_en'       => !empty($_POST['slug_en']) ? $_POST['slug_en'] : null,
            'desc_fr'       => trim($_POST['desc_fr'] ?? ''),
            'short_desc_fr' => strip_tags(trim($_POST['short_desc_fr'] ?? '')),
            'sku'           => strtoupper(strip_tags(trim($_POST['sku'] ?? ''))),
            'price'         => (float)($_POST['price'] ?? 0),
            'price_promo'   => !empty($_POST['price_promo']) ? (float)$_POST['price_promo'] : null,
            'price_b2b'     => !empty($_POST['price_b2b']) ? (float)$_POST['price_b2b'] : null,
            'stock_qty'     => (int)($_POST['stock_qty'] ?? 0),
            'material'      => strip_tags(trim($_POST['material'] ?? '')),
            'brand'         => strip_tags(trim($_POST['brand'] ?? '')),
            'country_origin'=> strip_tags(trim($_POST['country_origin'] ?? 'Maroc')),
            'roll_width_cm' => (float)($_POST['roll_width_cm'] ?? 53),
            'roll_length_m' => (float)($_POST['roll_length_m'] ?? 10),
            'is_featured'   => !empty($_POST['is_featured']) ? 1 : 0,
            'is_new'        => !empty($_POST['is_new']) ? 1 : 0,
            'is_active'     => !empty($_POST['is_active']) ? 1 : 0,
            'is_sample_available' => !empty($_POST['is_sample_available']) ? 1 : 0,
            'meta_title_fr' => strip_tags(trim($_POST['meta_title_fr'] ?? '')),
            'meta_desc_fr'  => strip_tags(trim($_POST['meta_desc_fr'] ?? '')),
        ];

        if (!$data['name_fr'] || $data['price'] <= 0) {
            header('Location: /admin/produits?error=validation'); exit;
        }

        if ($id > 0) {
            // Update
            $sets   = [];
            $params = [];
            foreach ($data as $col => $val) {
                $sets[]   = "{$col} = ?";
                $params[] = $val;
            }
            $params[] = $id;
            $this->db->query("UPDATE products SET " . implode(', ', $sets) . " WHERE id = ?", $params);
        } else {
            // Insert
            $cols   = implode(', ', array_keys($data));
            $placeholders = implode(', ', array_fill(0, count($data), '?'));
            $this->db->query("INSERT INTO products ({$cols}) VALUES ({$placeholders})", array_values($data));
            $id = (int)$this->db->getConnection()->lastInsertId();
        }

        // Handle image upload
        if (!empty($_FILES['image']['tmp_name'])) {
            $this->uploadImage($id, $_FILES['image']);
        }

        // Handle category assignment
        if (!empty($_POST['category_id'])) {
            $this->db->query("DELETE FROM product_categories WHERE product_id = ?", [$id]);
            $this->db->query("INSERT INTO product_categories (product_id, category_id) VALUES (?,?)", [$id, (int)$_POST['category_id']]);
        }

        header('Location: /admin/produits?saved=1'); exit;
    }

    public function toggle(): void {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $this->db->query("UPDATE products SET is_active = 1 - is_active WHERE id = ?", [$id]);
        }
        header('Location: /admin/produits'); exit;
    }

    public function delete(): void {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $this->db->query("UPDATE products SET is_active = 0 WHERE id = ?", [$id]);
        }
        header('Location: /admin/produits?deleted=1'); exit;
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────
    private function uploadImage(int $productId, array $file): void {
        $uploadDir = \BASE_PATH . '/public/assets/img/products/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed  = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (!in_array($ext, $allowed)) return;

        $filename = 'p-' . $productId . '-' . time() . '.' . $ext;
        $dest     = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            // Remove existing primary
            $this->db->query("UPDATE product_images SET is_primary = 0 WHERE product_id = ?", [$productId]);
            $this->db->query(
                "INSERT INTO product_images (product_id, filename, is_primary, sort_order) VALUES (?,?,1,0)",
                [$productId, $filename]
            );
        }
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
