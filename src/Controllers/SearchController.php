<?php
// src/Controllers/SearchController.php

class SearchController {
    private ProductModel $model;

    public function __construct() {
        $this->model = new ProductModel();
    }

    public function index() {
        $query    = strip_tags(trim($_GET['q'] ?? ''));
        $products = [];

        if (strlen($query) >= 2) {
            $products = $this->model->search($query, 24);
        }

        $title            = $query ? "Résultats pour \"{$query}\" | Itran Papier Peint" : 'Recherche | Itran Papier Peint';
        $meta_description = 'Recherchez parmi notre catalogue de papiers peints.';

        ob_start();
        require BASE_PATH . '/src/Views/pages/search.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }
}
