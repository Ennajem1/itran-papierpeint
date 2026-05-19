<?php
// src/Controllers/ProductController.php

class ProductController {
    private ProductModel $model;
    private CategoryModel $catModel;

    public function __construct() {
        $this->model    = new ProductModel();
        $this->catModel = new CategoryModel();
    }

    public function show(string $slug) {
        $product = $this->model->getBySlug($slug);

        if (!$product) {
            http_response_code(404);
            $title = '404 - Page introuvable';
            ob_start(); include BASE_PATH . '/src/Views/pages/404.php'; $content = ob_get_clean();
            require BASE_PATH . '/src/Views/layouts/main.php';
            return;
        }

        $this->model->incrementViews($product['id']);

        $images   = $this->model->getImages($product['id']);
        $variants = $this->model->getVariants($product['id']);
        $reviews  = $this->model->getReviews($product['id']);
        $related  = $this->model->getRelated($product['id'], 4);

        $lang = Lang::current();
        $title            = $product['meta_title'] ?: $product['name'] . ' | Itran Papier Peint';
        $meta_description = $product['meta_description'] ?: $product['short_desc'] ?? '';

        ob_start();
        require BASE_PATH . '/src/Views/pages/product.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }
}
