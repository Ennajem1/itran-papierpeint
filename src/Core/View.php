<?php
// src/Core/View.php — Helper to render views inside the main layout

class View {
    public static function render(string $page, array $data = []) {
        extract($data);
        ob_start();
        require BASE_PATH . '/src/Views/pages/' . $page . '.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }
}
