<?php
// src/Models/CartModel.php — Session-based cart (no DB needed)

class CartModel {
    private $session;

    public function __construct(Session $session) {
        $this->session = $session;
    }

    public function getCart(): array {
        return $this->session->get('cart') ?? [];
    }

    public function add(int $productId, int $quantity = 1, ?int $variantId = null, array $roomData = []): void {
        $cart = $this->getCart();
        $key = $productId . ($variantId ? '_' . $variantId : '');

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $quantity;
        } else {
            // Fetch product data
            $db = Database::getInstance();
            $lang = Lang::current();
            $stmt = $db->query(
                "SELECT id, name_{$lang} AS name, slug_{$lang} AS slug,
                        price, price_promo, sku,
                        (SELECT filename FROM product_images WHERE product_id = p.id AND is_primary=1 LIMIT 1) AS image
                 FROM products p WHERE id = ? AND is_active = 1",
                [$productId]
            );
            $product = $stmt->fetch();
            if (!$product) return;

            $actualPrice = $product['price_promo'] ?? $product['price'];
            $cart[$key] = [
                'product_id'  => $productId,
                'variant_id'  => $variantId,
                'name'        => $product['name'],
                'slug'        => $product['slug'],
                'sku'         => $product['sku'],
                'price'       => $actualPrice,
                'image'       => $product['image'],
                'quantity'    => $quantity,
                'room_data'   => $roomData,
            ];
        }
        $this->session->set('cart', $cart);
    }

    public function update(string $key, int $quantity): void {
        $cart = $this->getCart();
        if ($quantity <= 0) {
            unset($cart[$key]);
        } elseif (isset($cart[$key])) {
            $cart[$key]['quantity'] = $quantity;
        }
        $this->session->set('cart', $cart);
    }

    public function remove(string $key): void {
        $cart = $this->getCart();
        unset($cart[$key]);
        $this->session->set('cart', $cart);
    }

    public function clear(): void {
        $this->session->set('cart', []);
    }

    public function count(): int {
        return array_sum(array_column($this->getCart(), 'quantity'));
    }

    public function subtotal(): float {
        $total = 0;
        foreach ($this->getCart() as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    public function shipping(): float {
        return $this->subtotal() >= 500 ? 0 : 50;
    }

    public function total(): float {
        return $this->subtotal() + $this->shipping();
    }
}
