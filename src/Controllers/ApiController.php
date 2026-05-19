<?php
// src/Controllers/ApiController.php — JSON API endpoints

class ApiController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    private function json($data, int $code = 200) {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    public function cartAdd() {
        global $session;
        $cart      = new CartModel($session);
        $productId = (int)($_POST['product_id'] ?? 0);
        $qty       = max(1, (int)($_POST['quantity'] ?? 1));
        $variantId = !empty($_POST['variant_id']) ? (int)$_POST['variant_id'] : null;

        if (!$productId) $this->json(['error' => 'Invalid product'], 400);

        $cart->add($productId, $qty, $variantId);
        $this->json(['success' => true, 'count' => $cart->count(), 'subtotal' => $cart->subtotal()]);
    }

    public function cartUpdate() {
        global $session;
        $cart     = new CartModel($session);
        $key      = $_POST['key'] ?? '';
        $quantity = (int)($_POST['quantity'] ?? 0);
        $cart->update($key, $quantity);
        $this->json(['success' => true, 'count' => $cart->count(), 'subtotal' => $cart->subtotal()]);
    }

    public function search() {
        $q = strip_tags(trim($_GET['q'] ?? ''));
        if (strlen($q) < 2) $this->json(['products' => []]);

        $model    = new ProductModel();
        $products = $model->search($q, 8);
        $this->json(['products' => $products, 'query' => $q]);
    }

    public function newsletterSubscribe() {
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        if (!$email) $this->json(['error' => 'Email invalide'], 400);

        // Check if already subscribed (customers table)
        $existing = $this->db->query("SELECT id FROM customers WHERE email = ?", [$email])->fetch();
        if ($existing) {
            $this->db->query("UPDATE customers SET newsletter = 1 WHERE email = ?", [$email]);
        } else {
            $this->db->query(
                "INSERT INTO customers (email, newsletter, preferred_lang) VALUES (?,1,?)",
                [$email, Lang::current()]
            );
        }
        $this->json(['success' => true]);
    }

    public function reviewSubmit() {
        $productId = (int)($_POST['product_id'] ?? 0);
        $rating    = max(1, min(5, (int)($_POST['rating'] ?? 5)));
        $comment   = strip_tags(trim($_POST['comment'] ?? ''));

        if (!$productId || !$comment) $this->json(['error' => 'Données manquantes'], 400);

        $this->db->query(
            "INSERT INTO reviews (product_id, rating, comment, lang, is_approved)
             VALUES (?,?,?,?,0)",
            [$productId, $rating, $comment, Lang::current()]
        );
        $this->json(['success' => true, 'message' => 'Merci pour votre avis ! Il sera publié après modération.']);
    }

    public function estimatorCalculate() {
        $roomW    = (float)($_POST['room_width'] ?? 0);
        $roomH    = (float)($_POST['room_height'] ?? 0);
        $doors    = (int)($_POST['doors'] ?? 0);
        $windows  = (int)($_POST['windows'] ?? 0);
        $rollW    = (float)($_POST['roll_width'] ?? 0.53);
        $rollL    = (float)($_POST['roll_length'] ?? 10);
        $pattern  = (float)($_POST['pattern_repeat'] ?? 0);
        $pricePerRoll = (float)($_POST['price_per_roll'] ?? 0);

        if ($roomW <= 0 || $roomH <= 0) $this->json(['error' => 'Dimensions invalides'], 400);

        // Wall area minus openings
        $perimeter    = 2 * ($roomW + (float)($_POST['room_depth'] ?? $roomW));
        $wallArea     = $perimeter * $roomH;
        $openingArea  = ($doors * 2.0) + ($windows * 1.44); // standard sizes
        $netArea      = max(0, $wallArea - $openingArea);

        // Roll coverage accounting for pattern repeat
        $usableLengthPerRoll = $pattern > 0
            ? floor($rollL / ($rollH = $roomH + $pattern)) * ($rollH)
            : $rollL;
        $coveragePerRoll = $rollW * $rollL;
        $rollsNeeded     = ceil($netArea / $coveragePerRoll);
        $rollsWithWaste  = $rollsNeeded + max(1, ceil($rollsNeeded * 0.1)); // +10% waste

        $totalCost = $pricePerRoll > 0 ? $rollsWithWaste * $pricePerRoll : null;

        $this->json([
            'wall_area'       => round($netArea, 2),
            'rolls_min'       => $rollsNeeded,
            'rolls_recommended' => $rollsWithWaste,
            'total_cost'      => $totalCost,
            'coverage_per_roll' => round($coveragePerRoll, 2),
        ]);
    }

    public function productsFilter() {
        $model    = new ProductModel();
        $filters  = [
            'sort'      => $_GET['sort'] ?? '',
            'min_price' => $_GET['min_price'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'material'  => $_GET['material'] ?? '',
        ];
        $products = $model->getAll($filters, 1, 12);
        $this->json(['products' => $products]);
    }

    public function wishlistToggle() {
        global $session;
        $productId = (int)($_POST['product_id'] ?? 0);
        $wishlist  = $session->get('wishlist') ?? [];
        $key       = array_search($productId, $wishlist);

        if ($key !== false) {
            unset($wishlist[$key]);
            $wishlist = array_values($wishlist);
            $added    = false;
        } else {
            $wishlist[] = $productId;
            $added      = true;
        }

        $session->set('wishlist', $wishlist);
        $this->json(['success' => true, 'added' => $added, 'count' => count($wishlist)]);
    }

    public function inquirySubmit() {
        $name    = strip_tags(trim($_POST['name'] ?? ''));
        $email   = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $message = strip_tags(trim($_POST['message'] ?? ''));

        if (!$name || !$email || !$message) $this->json(['error' => 'Champs manquants'], 400);

        $this->db->query(
            "INSERT INTO inquiries (type, name, email, message, lang, ip_address) VALUES (?,?,?,?,?,?)",
            ['contact', $name, $email, $message, Lang::current(), $_SERVER['REMOTE_ADDR'] ?? '']
        );
        $this->json(['success' => true]);
    }

    public function generateSitemap() {
        // Basic sitemap generation
        $lang     = Lang::current();
        $products = $this->db->query("SELECT slug_{$lang} AS slug, updated_at FROM products WHERE is_active=1")->fetchAll();
        $cats     = $this->db->query("SELECT slug_{$lang} AS slug FROM categories WHERE is_active=1")->fetchAll();

        header('Content-Type: application/xml');
        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        $base = $_ENV['APP_URL'] ?? 'https://itranpapierpeint.com';

        $xml .= "<url><loc>{$base}/</loc><changefreq>weekly</changefreq><priority>1.0</priority></url>";
        foreach ($cats as $c)     { $xml .= "<url><loc>{$base}/categorie/{$c['slug']}</loc><priority>0.8</priority></url>"; }
        foreach ($products as $p) { $xml .= "<url><loc>{$base}/produit/{$p['slug']}</loc><lastmod>" . date('Y-m-d', strtotime($p['updated_at'])) . "</lastmod><priority>0.7</priority></url>"; }
        $xml .= '</urlset>';
        echo $xml;
        exit;
    }
}
