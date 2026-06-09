<!-- PRODUCT DETAIL PAGE -->
<div class="container section">
  <nav class="breadcrumb" style="margin-bottom:var(--space-8);">
    <a href="/">Accueil</a> <span>›</span>
    <a href="/categorie/tous">Collections</a> <span>›</span>
    <span><?= htmlspecialchars($product['name']) ?></span>
  </nav>

  <div class="product-detail-layout">

    <!-- ── GALLERY ─────────────────────────────────────── -->
    <div class="product-gallery">
      <div class="gallery-main" id="gallery-main">
        <?php if (!empty($images)): ?>
        <img src="/assets/img/products/<?= htmlspecialchars($images[0]['filename']) ?>" 
             alt="<?= htmlspecialchars($images[0]['alt'] ?? $product['name']) ?>" 
             id="main-image" class="gallery-main-img">
        <?php elseif (!empty($product['primary_image'])): ?>
        <img src="/assets/img/products/<?= htmlspecialchars($product['primary_image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="gallery-main-img">
        <?php else: ?>
        <div class="product-img-placeholder large"><span>🎨</span></div>
        <?php endif; ?>
        <button class="gallery-zoom-btn" id="zoom-btn" aria-label="Agrandir">⛶</button>
      </div>
      <?php if (count($images) > 1): ?>
      <div class="gallery-thumbs">
        <?php foreach ($images as $i => $img): ?>
        <img src="/assets/img/products/<?= htmlspecialchars($img['filename']) ?>" 
             alt="<?= htmlspecialchars($img['alt'] ?? $product['name']) ?>"
             class="gallery-thumb <?= $i === 0 ? 'active' : '' ?>"
             onclick="switchImage(this, '/assets/img/products/<?= htmlspecialchars($img['filename']) ?>')">
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- ── PRODUCT INFO ────────────────────────────────── -->
    <div class="product-info">
      <?php if ($product['is_featured']): ?><span class="badge badge-bestseller">Bestseller</span><?php endif; ?>
      <?php if ($product['is_new']): ?><span class="badge badge-new">Nouveau</span><?php endif; ?>

      <h1 class="product-title"><?= htmlspecialchars($product['name']) ?></h1>

      <?php if ($product['avg_rating'] > 0): ?>
      <div class="product-rating-row">
        <span class="stars"><?= str_repeat('★', round($product['avg_rating'])) . str_repeat('☆', 5-round($product['avg_rating'])) ?></span>
        <span class="rating-count"><?= $product['review_count'] ?> avis</span>
        <span class="sku-label">SKU: <?= htmlspecialchars($product['sku']) ?></span>
      </div>
      <?php endif; ?>

      <div class="product-price-block">
        <?php if ($product['price_promo']): ?>
        <span class="price-main price-promo"><?= number_format($product['price_promo'], 0, ',', ' ') ?> MAD</span>
        <span class="price-old"><?= number_format($product['price'], 0, ',', ' ') ?> MAD</span>
        <span class="badge badge-promo">-<?= round((1-$product['price_promo']/$product['price'])*100) ?>%</span>
        <?php else: ?>
        <span class="price-main"><?= number_format($product['price'], 0, ',', ' ') ?> MAD</span>
        <?php endif; ?>
        <span class="price-unit">/ rouleau</span>
      </div>

      <?php if (!empty($product['short_desc'])): ?>
      <p class="product-short-desc"><?= nl2br(htmlspecialchars($product['short_desc'])) ?></p>
      <?php endif; ?>

      <!-- Color Variants -->
      <?php if (!empty($variants)): ?>
      <div class="product-variants">
        <p class="variant-label">Couleur:</p>
        <div class="variant-swatches">
          <?php foreach ($variants as $v): ?>
          <button class="color-swatch" 
                  style="background:<?= htmlspecialchars($v['color_hex'] ?? '#ccc') ?>;"
                  title="<?= htmlspecialchars($v['color_name'] ?? '') ?>"
                  data-variant-id="<?= $v['id'] ?>">
          </button>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <!-- Quantity & Add to Cart -->
      <form class="add-to-cart-form" id="add-to-cart-form">
        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
        <input type="hidden" name="variant_id" id="selected-variant" value="">
        <div class="qty-row">
          <label class="qty-label">Quantité (rouleaux):</label>
          <div class="qty-control">
            <button type="button" class="qty-btn" onclick="changeQty(-1)">−</button>
            <input type="number" name="quantity" id="qty-input" value="1" min="1" max="99" class="qty-input">
            <button type="button" class="qty-btn" onclick="changeQty(1)">+</button>
          </div>
        </div>
        <div class="product-actions">
          <button type="submit" class="btn btn-primary btn-lg btn-icon flex-1">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
            Ajouter au Panier
          </button>
          <button type="button" class="btn btn-secondary btn-lg" id="wishlist-btn" data-id="<?= $product['id'] ?>">♡</button>
        </div>
      </form>

      <!-- Sample order -->
      <?php if ($product['is_sample_available']): ?>
      <div class="sample-cta">
        <p>🎨 <strong>Commander un échantillon</strong> — <?= number_format($product['sample_price'], 0, ',', ' ') ?> MAD (frais de livraison inclus)</p>
        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $_ENV['WHATSAPP_NUMBER'] ?? '212XXXXXXXXX') ?>?text=<?= urlencode('Bonjour ITRAN WALLS, je souhaite commander un échantillon de: ' . $product['name']) ?>"
           class="btn btn-whatsapp btn-sm" target="_blank">Commander via WhatsApp</a>
      </div>
      <?php endif; ?>

      <!-- Trust badges -->
      <div class="product-trust-badges">
        <span>🚚 Livraison 48h</span>
        <span>🔄 Retour 30 jours</span>
        <span>🔒 Paiement sécurisé</span>
      </div>

      <!-- Specs -->
      <?php if ($product['material'] || $product['roll_width_cm']): ?>
      <div class="product-specs">
        <h3>Caractéristiques Techniques</h3>
        <table class="specs-table">
          <?php if ($product['material']): ?><tr><td>Matière</td><td><?= htmlspecialchars($product['material']) ?></td></tr><?php endif; ?>
          <?php if ($product['finish']): ?><tr><td>Finition</td><td><?= htmlspecialchars($product['finish']) ?></td></tr><?php endif; ?>
          <?php if ($product['roll_width_cm']): ?><tr><td>Largeur du rouleau</td><td><?= $product['roll_width_cm'] ?> cm</td></tr><?php endif; ?>
          <?php if ($product['roll_length_m']): ?><tr><td>Longueur du rouleau</td><td><?= $product['roll_length_m'] ?> m</td></tr><?php endif; ?>
          <?php if ($product['pattern_repeat_cm']): ?><tr><td>Raccord de motif</td><td><?= $product['pattern_repeat_cm'] ?> cm</td></tr><?php endif; ?>
          <?php if ($product['country_origin']): ?><tr><td>Origine</td><td><?= htmlspecialchars($product['country_origin']) ?></td></tr><?php endif; ?>
          <?php if ($product['brand']): ?><tr><td>Marque</td><td><?= htmlspecialchars($product['brand']) ?></td></tr><?php endif; ?>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Description Tab -->
  <?php if (!empty($product['description'])): ?>
  <div class="product-description section-inner">
    <h2>Description</h2>
    <div class="description-content"><?= nl2br(htmlspecialchars($product['description'])) ?></div>
  </div>
  <?php endif; ?>

  <!-- Reviews -->
  <div class="product-reviews section-inner">
    <div class="reviews-header">
      <h2>Avis clients</h2>
      <button class="btn btn-secondary btn-sm" id="toggle-review-form">Laisser un avis</button>
    </div>

    <!-- Review Form -->
    <div class="review-form-wrap" id="review-form-wrap" style="display:none;">
      <form class="review-form" id="review-form">
        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
        <div class="star-rating-input" id="star-rating-input">
          <?php for ($i=5;$i>=1;$i--): ?>
          <input type="radio" name="rating" id="star<?= $i ?>" value="<?= $i ?>">
          <label for="star<?= $i ?>">★</label>
          <?php endfor; ?>
        </div>
        <textarea name="comment" class="form-input" rows="4" placeholder="Votre avis sur ce produit..." required></textarea>
        <button type="submit" class="btn btn-primary">Publier mon avis</button>
      </form>
    </div>

    <?php if (empty($reviews)): ?>
    <p class="empty-reviews">Aucun avis pour le moment. Soyez le premier !</p>
    <?php else: ?>
    <div class="reviews-list">
      <?php foreach ($reviews as $review): ?>
      <div class="review-card">
        <div class="review-stars"><span class="stars"><?= str_repeat('★', $review['rating']) . str_repeat('☆', 5-$review['rating']) ?></span>
          <?php if ($review['is_verified']): ?><span class="verified-badge">✓ Achat vérifié</span><?php endif; ?>
        </div>
        <p class="review-text">"<?= htmlspecialchars($review['comment']) ?>"</p>
        <div class="review-author">
          <div class="review-avatar"><?= strtoupper(substr($review['first_name'] ?? 'A', 0, 1) . substr($review['last_name'] ?? 'N', 0, 1)) ?></div>
          <div>
            <div class="review-author-name"><?= htmlspecialchars(($review['first_name'] ?? '') . ' ' . substr($review['last_name'] ?? '', 0, 1) . '.') ?></div>
            <div class="review-author-location"><?= htmlspecialchars($review['city'] ?? '') ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Related Products -->
  <?php if (!empty($related)): ?>
  <div class="section-inner">
    <h2>Vous pourriez aussi aimer</h2>
    <div class="grid grid-cols-4">
      <?php foreach ($related as $rp):
        $rSlug  = $rp['slug'] ?? $rp['slug_fr'];
        $rName  = $rp['name'] ?? $rp['name_fr'];
        $rPrice = $rp['price_promo'] ?? $rp['price'];
      ?>
      <div class="product-card">
        <div class="product-card-image">
          <?php if ($rp['primary_image']): ?>
          <img src="/assets/img/products/<?= htmlspecialchars($rp['primary_image']) ?>" alt="<?= htmlspecialchars($rName) ?>" loading="lazy">
          <?php else: ?><div class="product-img-placeholder"><span>🎨</span></div><?php endif; ?>
        </div>
        <div class="product-card-body">
          <h3 class="product-card-title"><a href="/produit/<?= htmlspecialchars($rSlug) ?>"><?= htmlspecialchars($rName) ?></a></h3>
          <div class="product-card-price"><span class="price-current"><?= number_format($rPrice,0,',',' ') ?> MAD</span><span class="price-unit">/ rouleau</span></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<script>
function changeQty(delta) {
  const input = document.getElementById('qty-input');
  const v = Math.max(1, Math.min(99, parseInt(input.value) + delta));
  input.value = v;
}
function switchImage(thumb, src) {
  document.getElementById('main-image').src = src;
  document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
  thumb.classList.add('active');
}
document.getElementById('add-to-cart-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const fd = new FormData(e.target);
  const params = new URLSearchParams(fd);
  const res = await fetch('/api/cart/add', {method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body: params.toString()});
  const d = await res.json();
  if (d.success) {
    document.querySelectorAll('.action-badge').forEach(b => b.textContent = d.count);
    const btn = e.target.querySelector('[type=submit]');
    btn.textContent = '✓ Ajouté au panier!';
    btn.style.background = 'var(--color-success)';
    setTimeout(() => { btn.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg> Ajouter au Panier'; btn.style.background = ''; }, 3000);
  }
});
document.getElementById('wishlist-btn').addEventListener('click', async function() {
  const res = await fetch('/api/wishlist/toggle', {method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:`product_id=${this.dataset.id}`});
  const d = await res.json();
  this.textContent = d.added ? '♥' : '♡';
  this.style.color = d.added ? 'var(--color-accent)' : '';
});
document.getElementById('toggle-review-form').addEventListener('click', function() {
  const form = document.getElementById('review-form-wrap');
  form.style.display = form.style.display === 'none' ? 'block' : 'none';
});
document.getElementById('review-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const fd = new FormData(e.target);
  const res = await fetch('/api/reviews/submit', {method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body: new URLSearchParams(fd).toString()});
  const d = await res.json();
  if (d.success) { alert(d.message); e.target.reset(); document.getElementById('review-form-wrap').style.display='none'; }
});
</script>
