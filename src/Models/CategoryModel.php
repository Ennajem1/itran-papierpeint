<?php
// src/Models/CategoryModel.php

class CategoryModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        $lang = Lang::current();
        $stmt = $this->db->query(
            "SELECT *, name_{$lang} AS name, desc_{$lang} AS description,
                    slug_{$lang} AS slug, meta_title_{$lang} AS meta_title,
                    meta_desc_{$lang} AS meta_description
             FROM categories WHERE is_active = 1 AND parent_id IS NULL
             ORDER BY sort_order ASC"
        );
        return $stmt->fetchAll();
    }

    public function getBySlug(string $slug): ?array {
        $lang = Lang::current();
        $stmt = $this->db->query(
            "SELECT *, name_{$lang} AS name, desc_{$lang} AS description,
                    seo_text_{$lang} AS seo_text, slug_{$lang} AS slug,
                    meta_title_{$lang} AS meta_title, meta_desc_{$lang} AS meta_description
             FROM categories WHERE slug_{$lang} = ? AND is_active = 1 LIMIT 1",
            [$slug]
        );
        return $stmt->fetch() ?: null;
    }

    public function countProducts(int $categoryId): int {
        $stmt = $this->db->query(
            "SELECT COUNT(*) FROM products p
             JOIN product_categories pc ON pc.product_id = p.id
             WHERE pc.category_id = ? AND p.is_active = 1",
            [$categoryId]
        );
        return (int)$stmt->fetchColumn();
    }
}
