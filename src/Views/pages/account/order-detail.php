<!-- src/Views/pages/account/order-detail.php -->
<section class="account-section">
  <div class="container">
    <div class="account-layout">
      <?php require BASE_PATH . '/src/Views/pages/account/_sidebar.php'; ?>
      <div class="account-main">

        <?php if (isset($_GET['updated'])): ?>
          <div class="alert alert-success">Statut mis à jour.</div>
        <?php endif; ?>

        <!-- Order Header -->
        <div class="order-detail-header">
          <div>
            <a href="/mon-compte" class="breadcrumb-link">← Mes commandes</a>
            <h1 class="account-page-title" style="margin-top:8px;">Commande #<?= htmlspecialchars($order['order_number']) ?></h1>
            <p class="account-page-subtitle">Passée le <?= date('d/m/Y à H:i', strtotime($order['created_at'])) ?></p>
          </div>
          <span class="status-badge status-<?= $order['status'] ?> status-badge-lg">
            <?= match($order['status']) {
              'pending'    => '⏳ En attente',
              'confirmed'  => '✅ Confirmée',
              'processing' => '🔧 En préparation',
              'shipped'    => '🚚 Expédiée',
              'delivered'  => '📦 Livrée',
              'cancelled'  => '❌ Annulée',
              'refunded'   => '↩️ Remboursée',
              default      => ucfirst($order['status'])
            } ?>
          </span>
        </div>

        <div class="order-detail-grid">

          <!-- Order Items -->
          <div class="account-card">
            <div class="account-card-header">
              <h2 class="account-card-title">Articles commandés</h2>
            </div>
            <div class="order-items-list">
              <?php foreach ($order['items'] as $item): ?>
              <div class="order-item-row">
                <div class="order-item-info">
                  <strong><?= htmlspecialchars($item['name']) ?></strong>
                  <span class="order-item-sku">Réf: <?= htmlspecialchars($item['sku'] ?? '—') ?></span>
                </div>
                <div class="order-item-qty">× <?= $item['quantity'] ?></div>
                <div class="order-item-price"><?= number_format($item['total'], 2) ?> MAD</div>
              </div>
              <?php endforeach; ?>
            </div>

            <div class="order-totals">
              <div class="order-total-row">
                <span>Sous-total</span>
                <span><?= number_format($order['subtotal'], 2) ?> MAD</span>
              </div>
              <div class="order-total-row">
                <span>Livraison</span>
                <span><?= $order['shipping_cost'] > 0 ? number_format($order['shipping_cost'], 2) . ' MAD' : 'Gratuite' ?></span>
              </div>
              <?php if ($order['discount_amount'] > 0): ?>
              <div class="order-total-row discount">
                <span>Réduction</span>
                <span>−<?= number_format($order['discount_amount'], 2) ?> MAD</span>
              </div>
              <?php endif; ?>
              <div class="order-total-row total-row">
                <span>Total</span>
                <strong><?= number_format($order['total'], 2) ?> MAD</strong>
              </div>
            </div>
          </div>

          <!-- Shipping & Payment Info -->
          <div style="display:flex;flex-direction:column;gap:20px;">
            <div class="account-card">
              <div class="account-card-header"><h2 class="account-card-title">Livraison</h2></div>
              <div class="info-block">
                <p><strong><?= htmlspecialchars($order['shipping_first_name'] . ' ' . $order['shipping_last_name']) ?></strong></p>
                <p><?= htmlspecialchars($order['shipping_address'] ?? '') ?></p>
                <p><?= htmlspecialchars($order['shipping_city'] ?? '') ?></p>
                <p><?= htmlspecialchars($order['shipping_phone'] ?? '') ?></p>
                <p><?= htmlspecialchars($order['shipping_email'] ?? '') ?></p>
                <?php if ($order['shipping_notes']): ?>
                  <p style="margin-top:8px;color:#6b5a3a;font-style:italic;">Note: <?= htmlspecialchars($order['shipping_notes']) ?></p>
                <?php endif; ?>
              </div>
            </div>

            <div class="account-card">
              <div class="account-card-header"><h2 class="account-card-title">Paiement</h2></div>
              <div class="info-block">
                <p><strong>Mode:</strong>
                <?= match($order['payment_method']) {
                  'cod'           => '💵 Paiement à la livraison',
                  'bank_transfer' => '🏦 Virement bancaire',
                  'whatsapp'      => '💬 Commande WhatsApp',
                  default         => ucfirst($order['payment_method'] ?? 'N/A')
                } ?></p>
                <p style="margin-top:8px;"><strong>Statut:</strong>
                  <span class="status-badge status-<?= $order['payment_status'] ?? 'pending' ?>">
                    <?= ucfirst($order['payment_status'] ?? 'pending') ?>
                  </span>
                </p>
              </div>
            </div>

            <div class="account-card">
              <div class="account-card-header"><h2 class="account-card-title">Besoin d'aide ?</h2></div>
              <p style="color:#6b5a3a;font-size:.9rem;margin-bottom:16px;">Pour toute question sur votre commande, contactez-nous.</p>
              <a href="https://wa.me/212" class="btn btn-primary btn-sm" target="_blank">💬 WhatsApp</a>
              <a href="/contact" class="btn btn-ghost btn-sm" style="margin-left:8px;">Email</a>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section>

<style>
.order-detail-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 20px; margin-bottom: 24px; }
.order-detail-grid { display: grid; grid-template-columns: 1fr 320px; gap: 24px; align-items: start; }
.breadcrumb-link { color: #c9a96e; text-decoration: none; font-size: .875rem; }
.breadcrumb-link:hover { text-decoration: underline; }
.status-badge-lg { padding: 8px 16px; font-size: .85rem; white-space: nowrap; }
.order-items-list { display: flex; flex-direction: column; border-top: 1px solid #f0e6d0; }
.order-item-row { display: grid; grid-template-columns: 1fr 60px 120px; gap: 12px; align-items: center; padding: 14px 0; border-bottom: 1px solid #f0e6d0; }
.order-item-info { display: flex; flex-direction: column; gap: 2px; }
.order-item-sku { font-size: .75rem; color: #8a7a5a; }
.order-item-qty { text-align: center; color: #6b5a3a; }
.order-item-price { text-align: right; font-weight: 600; color: #1a1209; }
.order-totals { margin-top: 16px; border-top: 2px solid #e8d5b0; padding-top: 16px; display: flex; flex-direction: column; gap: 8px; }
.order-total-row { display: flex; justify-content: space-between; font-size: .9rem; color: #4a3a2a; }
.order-total-row.discount { color: #16a34a; }
.order-total-row.total-row { font-size: 1.1rem; font-weight: 700; color: #1a1209; border-top: 1px solid #e8d5b0; margin-top: 8px; padding-top: 8px; }
.info-block p { margin: 4px 0; font-size: .9rem; color: #4a3a2a; }
@media (max-width: 900px) { .order-detail-grid { grid-template-columns: 1fr; } }
</style>
