<!-- CART PAGE -->
<div class="container section">
  <h1 class="page-title">Mon Panier</h1>

  <?php if (empty($cartItems)): ?>
  <div class="empty-state">
    <div class="empty-state-icon">🛒</div>
    <h2>Votre panier est vide</h2>
    <p>Explorez nos collections et trouvez le papier peint parfait pour votre intérieur.</p>
    <a href="/categorie/tous" class="btn btn-primary btn-lg">Découvrir nos collections</a>
  </div>
  <?php else: ?>
  <div class="cart-layout">
    <div class="cart-items">
      <div class="cart-header">
        <span>Produit</span>
        <span>Prix</span>
        <span>Quantité</span>
        <span>Total</span>
        <span></span>
      </div>
      <?php foreach ($cartItems as $key => $item): ?>
      <div class="cart-item">
        <div class="cart-item-product">
          <?php if ($item['image']): ?>
          <img src="/assets/img/products/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="cart-item-img">
          <?php else: ?><div class="cart-item-img-placeholder">🎨</div><?php endif; ?>
          <div>
            <p class="cart-item-name"><?= htmlspecialchars($item['name']) ?></p>
            <p class="cart-item-sku">SKU: <?= htmlspecialchars($item['sku']) ?></p>
          </div>
        </div>
        <div class="cart-item-price"><?= number_format($item['price'],0,',',' ') ?> MAD</div>
        <div class="cart-item-qty">
          <form method="POST" action="/panier/modifier" class="qty-form">
            <input type="hidden" name="key" value="<?= htmlspecialchars($key) ?>">
            <div class="qty-control">
              <button type="submit" name="quantity" value="<?= max(0,$item['quantity']-1) ?>" class="qty-btn">−</button>
              <span class="qty-value"><?= $item['quantity'] ?></span>
              <button type="submit" name="quantity" value="<?= $item['quantity']+1 ?>" class="qty-btn">+</button>
            </div>
          </form>
        </div>
        <div class="cart-item-total"><?= number_format($item['price']*$item['quantity'],0,',',' ') ?> MAD</div>
        <div class="cart-item-remove">
          <form method="POST" action="/panier/supprimer">
            <input type="hidden" name="key" value="<?= htmlspecialchars($key) ?>">
            <button type="submit" class="remove-btn" aria-label="Supprimer">✕</button>
          </form>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="cart-summary">
      <h2>Récapitulatif</h2>
      <div class="summary-row"><span>Sous-total</span><span><?= number_format($subtotal,0,',',' ') ?> MAD</span></div>
      <div class="summary-row">
        <span>Livraison</span>
        <span><?= $shipping === 0 ? '<span class="text-success">Gratuite</span>' : number_format($shipping,0,',',' ') . ' MAD' ?></span>
      </div>
      <?php if ($shipping > 0): ?>
      <p class="free-shipping-hint">➜ Plus que <?= number_format(500-$subtotal,0,',',' ') ?> MAD pour la livraison gratuite !</p>
      <?php endif; ?>
      <div class="summary-row summary-total"><strong>Total</strong><strong><?= number_format($total,0,',',' ') ?> MAD</strong></div>
      <a href="/commande" class="btn btn-primary btn-lg w-full">Passer la commande →</a>
      <a href="/categorie/tous" class="btn btn-secondary w-full" style="margin-top:var(--space-3);">← Continuer mes achats</a>
      <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $_ENV['WHATSAPP_NUMBER'] ?? '212XXXXXXXXX') ?>?text=<?= urlencode('Bonjour ITRAN WALLS, je voudrais finaliser ma commande') ?>" class="btn btn-whatsapp w-full" style="margin-top:var(--space-3);" target="_blank">Commander via WhatsApp</a>
    </div>
  </div>
  <?php endif; ?>
</div>
