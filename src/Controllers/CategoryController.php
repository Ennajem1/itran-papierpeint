<?php
// src/Controllers/CategoryController.php

class CategoryController {
    private ProductModel $productModel;
    private CategoryModel $catModel;

    public function __construct() {
        $this->productModel = new ProductModel();
        $this->catModel     = new CategoryModel();
    }

    public function show(string $slug) {
        $lang = Lang::current();

        // Special "tous" (all products)
        $category = null;
        $isAll    = ($slug === 'tous' || $slug === 'all' || $slug === 'كل');

        if (!$isAll) {
            $category = $this->catModel->getBySlug($slug);
            if (!$category) {
                http_response_code(404);
                $title = '404 - Catégorie introuvable';
                ob_start(); include BASE_PATH . '/src/Views/pages/404.php'; $content = ob_get_clean();
                require BASE_PATH . '/src/Views/layouts/main.php';
                return;
            }
        }

        $page    = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 12;
        $filters = [
            'sort'      => $_GET['sort'] ?? '',
            'min_price' => $_GET['min_price'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'material'  => $_GET['material'] ?? '',
        ];

        $products = $isAll
            ? $this->productModel->getAll($filters, $page, $perPage)
            : $this->productModel->getByCategory($slug, $filters, $page, $perPage);

        $categories = $this->catModel->getAll();

        $title = $isAll
            ? 'Toutes les Collections | Itran Papier Peint'
            : (!empty($category['meta_title']) ? $category['meta_title'] : $category['name'] . ' | Itran Papier Peint');
        $meta_description = $category['meta_description'] ?? 'Découvrez notre collection de papier peint au Maroc.';

        ob_start();
        require BASE_PATH . '/src/Views/pages/category.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }
}
