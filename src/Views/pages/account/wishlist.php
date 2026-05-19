<!-- src/Views/pages/account/wishlist.php -->
<section class="account-section">
  <div class="container">
    <div class="account-layout">
      <?php require BASE_PATH . '/src/Views/pages/account/_sidebar.php'; ?>
      <div class="account-main">

        <div class="account-card-header" style="margin-bottom:20px;">
          <h1 class="account-page-title">Ma Liste de Souhaits</h1>
          <span class="count-badge"><?= count($products) ?> article<?= count($products) !== 1 ? 's' : '' ?></span>
        </div>

        <?php if (empty($products)): ?>
          <div class="account-card">
            <div class="empty-state">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="empty-icon"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
              <p>Votre liste de souhaits est vide.</p>
              <a href="/categorie/salon" class="btn btn-primary btn-sm">Découvrir nos collections</a>
            </div>
          </div>
        <?php else: ?>
          <div class="products-grid products-grid--3">
            <?php foreach ($products as $p): ?>
            <div class="product-card">
              <a href="/produit/<?= htmlspecialchars($p['slug']) ?>" class="product-card-img-wrap">
                <?php if ($p['primary_image']): ?>
                  <img src="/assets/img/products/<?= htmlspecialchars($p['primary_image']) ?>"
                       alt="<?= htmlspecialchars($p['name']) ?>" class="product-card-img" loading="lazy">
                <?php else: ?>
                  <div class="product-card-img product-card-img--placeholder">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="40" height="40"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-5-5L5 21"/></svg>
                  </div>
                <?php endif; ?>
              </a>
              <div class="product-card-body">
                <h3 class="product-card-name">
                  <a href="/produit/<?= htmlspecialchars($p['slug']) ?>"><?= htmlspecialchars($p['name']) ?></a>
                </h3>
                <div class="product-card-price">
                  <?php if (!empty($p['price_promo'])): ?>
                    <span class="price-original"><?= number_format($p['price'], 2) ?> MAD</span>
                    <span class="price-promo"><?= number_format($p['price_promo'], 2) ?> MAD</span>
                  <?php else: ?>
                    <span class="price-current"><?= number_format($p['price'], 2) ?> MAD</span>
                  <?php endif; ?>
                </div>
                <div class="product-card-actions">
                  <form method="POST" action="/panier/ajouter" style="flex:1;">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-primary btn-sm" style="width:100%;">Ajouter au panier</button>
                  </form>
                  <button class="btn btn-ghost btn-sm wishlist-remove-btn"
                          data-product-id="<?= $p['id'] ?>" title="Retirer des favoris">
                    <svg viewBox="0 0 24 24" fill="#c9a96e" stroke="#c9a96e" stroke-width="2" width="18"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                  </button>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

      </div>
    </div>
  </div>
</section>

<style>
.account-page-title { font-family: 'Playfair Display', serif; font-size: 1.8rem; color: #1a1209; margin: 0; }
.account-page-subtitle { color: #6b5a3a; margin: 4px 0 0; }
.count-badge { background: #fdf8f0; border: 1px solid #e8d5b0; color: #6b5a3a; padding: 4px 12px; border-radius: 999px; font-size: .8rem; font-weight: 600; }
.products-grid--3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
.product-card { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,.06); transition: transform .2s, box-shadow .2s; }
.product-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.12); }
.product-card-img-wrap { display: block; aspect-ratio: 1; overflow: hidden; }
.product-card-img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s; }
.product-card:hover .product-card-img { transform: scale(1.05); }
.product-card-img--placeholder { display: flex; align-items: center; justify-content: center; background: #fdf8f0; color: #c4b49a; height: 100%; }
.product-card-body { padding: 16px; display: flex; flex-direction: column; gap: 8px; }
.product-card-name a { color: #1a1209; text-decoration: none; font-weight: 600; font-size: .9rem; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.product-card-price { display: flex; gap: 8px; align-items: center; }
.price-current { font-weight: 700; color: #c9a96e; font-size: 1rem; }
.price-promo { font-weight: 700; color: #dc2626; font-size: 1rem; }
.price-original { text-decoration: line-through; color: #8a7a5a; font-size: .85rem; }
.product-card-actions { display: flex; gap: 8px; align-items: center; }
.wishlist-remove-btn { padding: 8px; flex-shrink: 0; }
@media (max-width: 700px) { .products-grid--3 { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 450px) { .products-grid--3 { grid-template-columns: 1fr; } }
</style>
<script>
document.querySelectorAll('.wishlist-remove-btn').forEach(btn => {
  btn.addEventListener('click', async () => {
    const productId = btn.dataset.productId;
    const res = await fetch('/api/wishlist/toggle', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: `product_id=${productId}`
    });
    if (res.ok) btn.closest('.product-card').remove();
  });
});
</script>
