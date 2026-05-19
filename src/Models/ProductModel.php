<?php
// src/Models/ProductModel.php

class ProductModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getFeatured(int $limit = 8): array {
        $lang = Lang::current();
        $stmt = $this->db->query(
            "SELECT p.*, pi.filename AS primary_image,
                    p.name_{$lang} AS name, p.short_desc_{$lang} AS short_desc,
                    p.slug_{$lang} AS slug, c.name_{$lang} AS category_name
             FROM products p
             LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
             LEFT JOIN product_categories pc ON pc.product_id = p.id
             LEFT JOIN categories c ON c.id = pc.category_id
             WHERE p.is_active = 1 AND p.is_featured = 1
             ORDER BY p.sort_order ASC, p.created_at DESC
             LIMIT ?",
            [$limit]
        );
        return $stmt->fetchAll();
    }

    public function getBySlug(string $slug): ?array {
        $lang = Lang::current();
        $stmt = $this->db->query(
            "SELECT p.*, p.name_{$lang} AS name, p.desc_{$lang} AS description,
                    p.short_desc_{$lang} AS short_desc, p.slug_{$lang} AS slug,
                    p.meta_title_{$lang} AS meta_title, p.meta_desc_{$lang} AS meta_description
             FROM products p
             WHERE p.slug_{$lang} = ? AND p.is_active = 1
             LIMIT 1",
            [$slug]
        );
        return $stmt->fetch() ?: null;
    }

    public function getImages(int $productId): array {
        $lang = Lang::current();
        $stmt = $this->db->query(
            "SELECT *, alt_{$lang} AS alt FROM product_images WHERE product_id = ? ORDER BY sort_order ASC",
            [$productId]
        );
        return $stmt->fetchAll();
    }

    public function getVariants(int $productId): array {
        $lang = Lang::current();
        $stmt = $this->db->query(
            "SELECT *, color_name_{$lang} AS color_name FROM product_variants WHERE product_id = ? AND is_active = 1",
            [$productId]
        );
        return $stmt->fetchAll();
    }

    public function getRelated(int $productId, int $limit = 4): array {
        $lang = Lang::current();
        $stmt = $this->db->query(
            "SELECT p.*, pi.filename AS primary_image, p.name_{$lang} AS name,
                    p.slug_{$lang} AS slug, c.name_{$lang} AS category_name
             FROM products p
             LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
             LEFT JOIN product_categories pc ON pc.product_id = p.id
             LEFT JOIN categories c ON c.id = pc.category_id
             WHERE p.is_active = 1 AND p.id != ?
             ORDER BY RAND() LIMIT ?",
            [$productId, $limit]
        );
        return $stmt->fetchAll();
    }

    public function getByCategory(string $slug, array $filters = [], int $page = 1, int $perPage = 12): array {
        $lang = Lang::current();
        $offset = ($page - 1) * $perPage;
        $params = [$slug];

        $sql = "SELECT p.*, pi.filename AS primary_image,
                        p.name_{$lang} AS name, p.short_desc_{$lang} AS short_desc,
                        p.slug_{$lang} AS slug, c.name_{$lang} AS category_name
                FROM products p
                LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
                LEFT JOIN product_categories pc ON pc.product_id = p.id
                LEFT JOIN categories c ON c.id = pc.category_id
                WHERE p.is_active = 1 AND c.slug_{$lang} = ?";

        if (!empty($filters['min_price'])) { $sql .= " AND p.price >= ?"; $params[] = $filters['min_price']; }
        if (!empty($filters['max_price'])) { $sql .= " AND p.price <= ?"; $params[] = $filters['max_price']; }
        if (!empty($filters['material']))  { $sql .= " AND p.material = ?"; $params[] = $filters['material']; }

        $orderMap = ['price_asc' => 'p.price ASC', 'price_desc' => 'p.price DESC',
                     'newest' => 'p.created_at DESC', 'rating' => 'p.avg_rating DESC'];
        $order = $orderMap[$filters['sort'] ?? ''] ?? 'p.sort_order ASC, p.is_featured DESC';
        $sql .= " GROUP BY p.id ORDER BY {$order} LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;

        return $this->db->query($sql, $params)->fetchAll();
    }

    public function search(string $query, int $limit = 20): array {
        $lang = Lang::current();
        $q = '%' . $query . '%';
        $stmt = $this->db->query(
            "SELECT p.*, pi.filename AS primary_image, p.name_{$lang} AS name,
                    p.slug_{$lang} AS slug
             FROM products p
             LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
             WHERE p.is_active = 1 AND (p.name_{$lang} LIKE ? OR p.short_desc_{$lang} LIKE ?)
             ORDER BY p.is_featured DESC, p.avg_rating DESC LIMIT ?",
            [$q, $q, $limit]
        );
        return $stmt->fetchAll();
    }

    public function incrementViews(int $id): void {
        $this->db->query("UPDATE products SET views = views + 1 WHERE id = ?", [$id]);
    }

    public function getReviews(int $productId): array {
        $stmt = $this->db->query(
            "SELECT r.*, c.first_name, c.last_name, c.city
             FROM reviews r LEFT JOIN customers c ON c.id = r.customer_id
             WHERE r.product_id = ? AND r.is_approved = 1
             ORDER BY r.created_at DESC LIMIT 20",
            [$productId]
        );
        return $stmt->fetchAll();
    }

    public function getAll(array $filters = [], int $page = 1, int $perPage = 12): array {
        $lang = Lang::current();
        $offset = ($page - 1) * $perPage;
        $params = [];
        $sql = "SELECT p.*, pi.filename AS primary_image,
                        p.name_{$lang} AS name, p.short_desc_{$lang} AS short_desc,
                        p.slug_{$lang} AS slug, c.name_{$lang} AS category_name
                FROM products p
                LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_primary = 1
                LEFT JOIN product_categories pc ON pc.product_id = p.id
                LEFT JOIN categories c ON c.id = pc.category_id
                WHERE p.is_active = 1";

        if (!empty($filters['min_price'])) { $sql .= " AND p.price >= ?"; $params[] = $filters['min_price']; }
        if (!empty($filters['max_price'])) { $sql .= " AND p.price <= ?"; $params[] = $filters['max_price']; }
        if (!empty($filters['material']))  { $sql .= " AND p.material = ?"; $params[] = $filters['material']; }

        $orderMap = ['price_asc' => 'p.price ASC', 'price_desc' => 'p.price DESC',
                     'newest' => 'p.created_at DESC', 'rating' => 'p.avg_rating DESC'];
        $order = $orderMap[$filters['sort'] ?? ''] ?? 'p.is_featured DESC, p.sort_order ASC';
        $sql .= " GROUP BY p.id ORDER BY {$order} LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;

        return $this->db->query($sql, $params)->fetchAll();
    }
}
