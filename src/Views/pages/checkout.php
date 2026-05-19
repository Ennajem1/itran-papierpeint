<!-- CHECKOUT PAGE -->
<?php if (!empty($_GET['error'])): ?>
<div class="alert alert-error container" style="margin-top:var(--space-8);">
  <?= $_GET['error'] === 'missing_fields' ? 'Veuillez remplir tous les champs obligatoires.' : 'Adresse email invalide.' ?>
</div>
<?php endif; ?>
<div class="container section">
  <h1 class="page-title">Finaliser ma Commande</h1>
  <div class="checkout-layout">

    <!-- ── ORDER FORM ──────────────────────────────────── -->
    <div class="checkout-form-wrap">
      <form method="POST" action="/commande/traiter" class="checkout-form" id="checkout-form">

        <div class="form-section">
          <h2>Informations de Livraison</h2>
          <div class="form-row-2">
            <div class="form-group">
              <label class="form-label" for="first_name">Prénom *</label>
              <input type="text" name="first_name" id="first_name" class="form-input" required placeholder="Mohammed">
            </div>
            <div class="form-group">
              <label class="form-label" for="last_name">Nom *</label>
              <input type="text" name="last_name" id="last_name" class="form-input" required placeholder="Alami">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" for="email">Email *</label>
            <input type="email" name="email" id="email" class="form-input" required placeholder="email@exemple.ma">
          </div>
          <div class="form-group">
            <label class="form-label" for="phone">Téléphone / WhatsApp *</label>
            <input type="tel" name="phone" id="phone" class="form-input" required placeholder="+212 6XX XXX XXX">
          </div>
          <div class="form-group">
            <label class="form-label" for="address">Adresse complète *</label>
            <textarea name="address" id="address" class="form-input" rows="2" required placeholder="N° rue, quartier, immeuble..."></textarea>
          </div>
          <div class="form-group">
            <label class="form-label" for="city">Ville *</label>
            <select name="city" id="city" class="form-select" required>
              <option value="">Choisir une ville</option>
              <?php foreach (['Casablanca','Rabat','Marrakech','Fès','Tanger','Agadir','Meknès','Oujda','Kénitra','Tétouan','Salé','Mohammedia','El Jadida','Béni Mellal','Nador','Autres'] as $city): ?>
              <option value="<?= $city ?>"><?= $city ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="notes">Notes de commande (optionnel)</label>
            <textarea name="notes" id="notes" class="form-input" rows="2" placeholder="Instructions spéciales pour la livraison..."></textarea>
          </div>
        </div>

        <div class="form-section">
          <h2>Mode de Paiement</h2>
          <div class="payment-options">
            <label class="payment-option">
              <input type="radio" name="payment_method" value="cod" checked>
              <div class="payment-option-card">
                <span class="payment-icon">💵</span>
                <div>
                  <strong>Paiement à la livraison</strong>
                  <p>Payez en cash à la réception de votre commande</p>
                </div>
              </div>
            </label>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-full" id="place-order-btn">
          Confirmer ma Commande ✓
        </button>
        <p class="checkout-legal">En passant votre commande, vous acceptez nos conditions générales de vente.</p>
      </form>
    </div>

    <!-- ── ORDER SUMMARY ───────────────────────────────── -->
    <div class="order-summary-wrap">
      <div class="order-summary">
        <h2>Votre Commande</h2>
        <?php foreach ($cartItems as $item): ?>
        <div class="order-summary-item">
          <div class="order-summary-item-info">
            <strong><?= htmlspecialchars($item['name']) ?></strong>
            <span class="text-muted">× <?= $item['quantity'] ?></span>
          </div>
          <span><?= number_format($item['price']*$item['quantity'],0,',',' ') ?> MAD</span>
        </div>
        <?php endforeach; ?>
        <div class="order-summary-divider"></div>
        <div class="summary-row"><span>Sous-total</span><span><?= number_format($subtotal,0,',',' ') ?> MAD</span></div>
        <div class="summary-row">
          <span>Livraison</span>
          <span><?= $shipping === 0 ? '<span class="text-success">Gratuite</span>' : number_format($shipping,0,',',' ') . ' MAD' ?></span>
        </div>
        <div class="summary-row summary-total"><strong>TOTAL</strong><strong><?= number_format($total,0,',',' ') ?> MAD</strong></div>
        <div class="trust-badges-checkout">
          <span>🔒 Paiement sécurisé</span>
          <span>🚚 Livraison rapide</span>
          <span>🔄 Retour 30 jours</span>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
document.getElementById('checkout-form').addEventListener('submit', function() {
  const btn = document.getElementById('place-order-btn');
  btn.textContent = 'Traitement en cours...';
  btn.disabled = true;
});
</script>
