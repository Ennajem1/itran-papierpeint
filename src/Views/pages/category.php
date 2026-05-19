<!-- CATEGORY PAGE -->
<div class="page-hero category-hero">
  <?php if (!empty($category['image'])): ?>
  <img src="/assets/img/categories/<?= htmlspecialchars($category['image']) ?>" alt="<?= htmlspecialchars($category['name'] ?? '') ?>" class="page-hero-img">
  <?php endif; ?>
  <div class="page-hero-overlay"></div>
  <div class="container">
    <nav class="breadcrumb"><a href="/">Accueil</a> <span>›</span> <span><?= htmlspecialchars($isAll ? 'Toutes les Collections' : ($category['name'] ?? '')) ?></span></nav>
    <h1><?= htmlspecialchars($isAll ? 'Toutes nos Collections' : ($category['name'] ?? 'Collections')) ?></h1>
  </div>
</div>
<div class="container section">
  <div class="catalog-layout">
    <aside class="filter-sidebar" id="filter-sidebar">
      <div class="filter-sidebar-header">
        <h3>Filtres</h3>
        <button class="filter-close mobile-only" id="filter-close">✕</button>
      </div>
      <form method="GET" class="filter-form">
        <div class="filter-group">
          <h4 class="filter-group-title">Catégories</h4>
          <?php foreach ($categories as $cat): $cslug = $cat['slug'] ?? $cat['slug_fr']; $cname = $cat['name'] ?? $cat['name_fr']; ?>
          <a href="/categorie/<?= htmlspecialchars($cslug) ?>" class="filter-cat-link <?= (($category['id'] ?? 0) == $cat['id']) ? 'active' : '' ?>"><?= htmlspecialchars($cname) ?></a>
          <?php endforeach; ?>
          <a href="/categorie/tous" class="filter-cat-link <?= $isAll ? 'active' : '' ?>">Tout voir</a>
        </div>
        <div class="filter-group">
          <h4 class="filter-group-title">Trier par</h4>
          <select name="sort" class="form-select" onchange="this.form.submit()">
            <option value="">Popularité</option>
            <option value="newest" <?= ($_GET['sort']??'')==='newest' ? 'selected' : '' ?>>Nouveautés</option>
            <option value="price_asc" <?= ($_GET['sort']??'')==='price_asc' ? 'selected' : '' ?>>Prix ↑</option>
            <option value="price_desc" <?= ($_GET['sort']??'')==='price_desc' ? 'selected' : '' ?>>Prix ↓</option>
            <option value="rating" <?= ($_GET['sort']??'')==='rating' ? 'selected' : '' ?>>Mieux notés</option>
          </select>
        </div>
        <div class="filter-group">
          <h4 class="filter-group-title">Budget MAD / rouleau</h4>
          <div class="price-range">
            <input type="number" name="min_price" placeholder="Min" value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>" class="form-input price-input">
            <span>–</span>
            <input type="number" name="max_price" placeholder="Max" value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>" class="form-input price-input">
          </div>
        </div>
        <button type="submit" class="btn btn-primary w-full">Appliquer</button>
        <a href="?" class="btn btn-secondary w-full" style="margin-top:8px;">Réinitialiser</a>
      </form>
    </aside>
    <div class="catalog-main">
      <div class="catalog-topbar">
        <p class="result-count"><?= count($products) ?> produit<?= count($products) !== 1 ? 's' : '' ?> trouvé<?= count($products) !== 1 ? 's' : '' ?></p>
        <button class="btn btn-secondary btn-sm mobile-only" id="filter-toggle">⚙ Filtres</button>
      </div>
      <?php if (empty($products)): ?>
      <div class="empty-state">
        <div class="empty-state-icon">🔍</div>
        <h3>Aucun produit trouvé</h3>
        <p>Modifiez vos filtres ou explorez toutes nos collections.</p>
        <a href="/categorie/tous" class="btn btn-primary">Voir tout</a>
      </div>
      <?php else: ?>
      <div class="grid grid-cols-3" id="products-grid">
        <?php foreach ($products as $p):
          $slug  = $p['slug'] ?? $p['slug_fr'];
          $name  = $p['name'] ?? $p['name_fr'];
          $price = $p['price_promo'] ?? $p['price'];
          $img   = $p['primary_image'] ?? null;
        ?>
        <div class="product-card">
          <div class="product-card-image">
            <?php if ($p['price_promo']): ?><span class="badge badge-promo">-<?= round((1-$p['price_promo']/$p['price'])*100) ?>%</span>
            <?php elseif ($p['is_new']): ?><span class="badge badge-new">Nouveau</span>
            <?php elseif ($p['is_featured']): ?><span class="badge badge-bestseller">Bestseller</span><?php endif; ?>
            <button class="product-wishlist" data-id="<?= $p['id'] ?>" aria-label="Favoris">♡</button>
            <?php if ($img): ?>
            <img src="/assets/img/products/<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($name) ?>" loading="lazy">
            <?php else: ?><div class="product-img-placeholder"><span>🎨</span></div><?php endif; ?>
            <div class="product-quick-add">
              <button class="btn btn-primary btn-sm add-to-cart-btn" data-id="<?= $p['id'] ?>">Ajouter au Panier</button>
            </div>
          </div>
          <div class="product-card-body">
            <?php if (!empty($p['category_name'])): ?><span class="product-card-category"><?= htmlspecialchars($p['category_name']) ?></span><?php endif; ?>
            <h3 class="product-card-title"><a href="/produit/<?= htmlspecialchars($slug) ?>"><?= htmlspecialchars($name) ?></a></h3>
            <?php if ($p['avg_rating'] > 0): ?>
            <div class="product-card-rating">
              <span class="stars"><?= str_repeat('★', round($p['avg_rating'])) . str_repeat('☆', 5-round($p['avg_rating'])) ?></span>
              <span class="rating-count">(<?= $p['review_count'] ?>)</span>
            </div>
            <?php endif; ?>
            <div class="product-card-price">
              <span class="price-current <?= $p['price_promo'] ? 'price-promo' : '' ?>"><?= number_format($price,0,',',' ') ?> MAD</span>
              <?php if ($p['price_promo']): ?><span class="price-old"><?= number_format($p['price'],0,',',' ') ?> MAD</span><?php endif; ?>
              <span class="price-unit">/ rouleau</span>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<script>
document.getElementById('filter-toggle')?.addEventListener('click',()=>document.getElementById('filter-sidebar')?.classList.add('open'));
document.getElementById('filter-close')?.addEventListener('click',()=>document.getElementById('filter-sidebar')?.classList.remove('open'));
document.querySelectorAll('.add-to-cart-btn').forEach(btn=>{
  btn.addEventListener('click',async()=>{
    const res=await fetch('/api/cart/add',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:`product_id=${btn.dataset.id}&quantity=1`});
    const d=await res.json();
    if(d.success){document.querySelectorAll('.action-badge').forEach(b=>b.textContent=d.count);btn.textContent='✓ Ajouté!';setTimeout(()=>btn.textContent='Ajouter au Panier',2000);}
  });
});
document.querySelectorAll('.product-wishlist').forEach(btn=>{
  btn.addEventListener('click',async()=>{
    const res=await fetch('/api/wishlist/toggle',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:`product_id=${btn.dataset.id}`});
    const d=await res.json();btn.textContent=d.added?'♥':'♡';btn.style.color=d.added?'var(--color-accent)':'';
  });
});
</script>
