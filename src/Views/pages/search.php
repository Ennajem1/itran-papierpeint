<!-- SEARCH RESULTS PAGE -->
<div class="container section">
  <h1 class="page-title">
    <?php if ($query): ?>
    Résultats pour "<span class="text-accent"><?= htmlspecialchars($query) ?></span>"
    <?php else: ?>
    Rechercher
    <?php endif; ?>
  </h1>

  <!-- Search Bar -->
  <form method="GET" action="/recherche" class="search-page-form">
    <div class="search-input-wrap">
      <input type="text" name="q" value="<?= htmlspecialchars($query) ?>" 
             class="form-input search-page-input" placeholder="Rechercher un papier peint..." autofocus>
      <button type="submit" class="btn btn-primary">Rechercher</button>
    </div>
  </form>

  <?php if ($query && empty($products)): ?>
  <div class="empty-state">
    <div class="empty-state-icon">🔍</div>
    <h3>Aucun résultat pour "<?= htmlspecialchars($query) ?>"</h3>
    <p>Essayez avec d'autres termes ou explorez nos collections.</p>
    <a href="/categorie/tous" class="btn btn-primary">Voir toutes les collections</a>
  </div>
  <?php elseif (!empty($products)): ?>
  <p class="result-count" style="margin-bottom:var(--space-6);"><?= count($products) ?> résultat<?= count($products) !== 1 ? 's' : '' ?></p>
  <div class="grid grid-cols-4">
    <?php foreach ($products as $p):
      $slug  = $p['slug'] ?? $p['slug_fr'];
      $name  = $p['name'] ?? $p['name_fr'];
      $price = $p['price_promo'] ?? $p['price'];
    ?>
    <div class="product-card">
      <div class="product-card-image">
        <?php if ($p['primary_image']): ?>
        <img src="/assets/img/products/<?= htmlspecialchars($p['primary_image']) ?>" alt="<?= htmlspecialchars($name) ?>" loading="lazy">
        <?php else: ?><div class="product-img-placeholder"><span>🎨</span></div><?php endif; ?>
        <div class="product-quick-add">
          <button class="btn btn-primary btn-sm add-to-cart-btn" data-id="<?= $p['id'] ?>">Ajouter au Panier</button>
        </div>
      </div>
      <div class="product-card-body">
        <h3 class="product-card-title"><a href="/produit/<?= htmlspecialchars($slug) ?>"><?= htmlspecialchars($name) ?></a></h3>
        <div class="product-card-price">
          <span class="price-current"><?= number_format($price,0,',',' ') ?> MAD</span>
          <span class="price-unit">/ rouleau</span>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
<script>
document.querySelectorAll('.add-to-cart-btn').forEach(btn=>{
  btn.addEventListener('click',async()=>{
    const res=await fetch('/api/cart/add',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:`product_id=${btn.dataset.id}&quantity=1`});
    const d=await res.json();
    if(d.success){document.querySelectorAll('.action-badge').forEach(b=>b.textContent=d.count);btn.textContent='✓';setTimeout(()=>btn.textContent='Ajouter au Panier',2000);}
  });
});
</script>
