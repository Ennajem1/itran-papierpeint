<?php
// src/Controllers/BlogController.php

class BlogController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function index() {
        $lang  = Lang::current();
        $page  = max(1, (int)($_GET['page'] ?? 1));
        $limit = 9;
        $offset = ($page - 1) * $limit;

        $posts = $this->db->query(
            "SELECT *, title_{$lang} AS title, excerpt_{$lang} AS excerpt,
                    slug_{$lang} AS slug, meta_title_{$lang} AS meta_title
             FROM blog_posts WHERE is_published = 1
             ORDER BY published_at DESC LIMIT ? OFFSET ?",
            [$limit, $offset]
        )->fetchAll();

        $total = (int)$this->db->query("SELECT COUNT(*) FROM blog_posts WHERE is_published = 1")->fetchColumn();
        $pages = ceil($total / $limit);

        $title            = 'Blog Décoration | Itran Papier Peint';
        $meta_description = 'Conseils déco, tendances papier peint et inspiration intérieure pour votre maison au Maroc.';

        ob_start();
        require BASE_PATH . '/src/Views/pages/blog.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }

    public function show(string $slug) {
        $lang = Lang::current();
        $post = $this->db->query(
            "SELECT *, title_{$lang} AS title, content_{$lang} AS body,
                    excerpt_{$lang} AS excerpt, slug_{$lang} AS slug,
                    meta_title_{$lang} AS meta_title, meta_desc_{$lang} AS meta_description
             FROM blog_posts WHERE slug_{$lang} = ? AND is_published = 1 LIMIT 1",
            [$slug]
        )->fetch();

        if (!$post) {
            http_response_code(404);
            $title = '404 - Article introuvable';
            ob_start(); include BASE_PATH . '/src/Views/pages/404.php'; $content = ob_get_clean();
            require BASE_PATH . '/src/Views/layouts/main.php';
            return;
        }

        // Increment views
        $this->db->query("UPDATE blog_posts SET views = views + 1 WHERE id = ?", [$post['id']]);

        // Related posts
        $related = $this->db->query(
            "SELECT *, title_{$lang} AS title, excerpt_{$lang} AS excerpt, slug_{$lang} AS slug
             FROM blog_posts WHERE is_published = 1 AND id != ? ORDER BY RAND() LIMIT 3",
            [$post['id']]
        )->fetchAll();

        $title            = $post['meta_title'] ?: $post['title'] . ' | Itran Papier Peint';
        $meta_description = $post['meta_description'] ?: $post['excerpt'] ?? '';

        ob_start();
        require BASE_PATH . '/src/Views/pages/blog-post.php';
        $content = ob_get_clean();
        require BASE_PATH . '/src/Views/layouts/main.php';
    }
}
