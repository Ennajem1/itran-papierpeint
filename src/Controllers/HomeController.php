<?php
// src/Controllers/HomeController.php

class HomeController {
    public function index() {
        $title            = 'Itran Papier Peint | N°1 Papier Peint au Maroc';
        $meta_description = 'Spécialiste du papier peint au Maroc. Livraison partout au Maroc. Collections haut de gamme, estimateur gratuit, échantillons disponibles.';

        ob_start();
        require BASE_PATH . '/src/Views/pages/home.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }

    public function calculator() {
        $title            = 'Estimateur de Rouleaux Gratuit | Itran Papier Peint';
        $meta_description = 'Calculez gratuitement le nombre de rouleaux de papier peint pour votre pièce. Outil précis et instantané.';

        ob_start();
        require BASE_PATH . '/src/Views/pages/calculator.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }

    public function professionals() {
        $title            = 'Espace Professionnels | Itran Papier Peint';
        $meta_description = 'Programme spécial architectes, décorateurs et professionnels du bâtiment. Tarifs B2B, échantillons gratuits.';

        ob_start();
        require BASE_PATH . '/src/Views/pages/professionals.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }

    public function about() {
        $title            = 'Notre Histoire | Itran Papier Peint';
        $meta_description = 'Découvrez l\'histoire d\'Itran Decor et notre mission : démocratiser le beau papier peint au Maroc.';

        ob_start();
        require BASE_PATH . '/src/Views/pages/about.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }
}
