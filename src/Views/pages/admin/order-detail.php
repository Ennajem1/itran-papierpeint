<!-- src/Views/pages/admin/order-detail.php -->
<div class="order-admin-header mb-6">
  <div>
    <a href="/admin/commandes" class="breadcrumb-link">← Retour aux commandes</a>
    <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--dark);margin-top:6px;">
      Commande <span style="color:var(--gold);">#<?= htmlspecialchars($order['order_number']) ?></span>
    </h2>
    <p class="text-muted" style="font-size:.85rem;">Passée le <?= date('d/m/Y à H:i', strtotime($order['created_at'])) ?></p>
  </div>
  <div class="flex gap-3 items-center">
    <span class="badge badge-<?= $order['status'] ?>" style="font-size:.85rem;padding:6px 14px;"><?= ucfirst($order['status']) ?></span>
  </div>
</div>

<div class="order-admin-grid">

  <!-- Left column -->
  <div style="display:flex;flex-direction:column;gap:20px;">

    <!-- Items -->
    <div class="admin-card">
      <div class="admin-card-header"><h2 class="admin-card-title">Articles</h2></div>
      <div class="admin-table-wrap">
        <table class="admin-table">
          <thead><tr><th>Image</th><th>Produit</th><th>SKU</th><th>Qté</th><th>Prix unit.</th><th>Total</th></tr></thead>
          <tbody>
            <?php foreach ($order['items'] as $item): ?>
            <tr>
              <td>
                <?php if (!empty($item['image'])): ?>
                  <img src="/assets/img/products/<?= htmlspecialchars($item['image']) ?>" alt="" class="product-thumb">
                <?php else: ?>
                  <div class="product-thumb" style="background:#f5ede0;"></div>
                <?php endif; ?>
              </td>
              <td><strong><?= htmlspecialchars($item['name_fr'] ?? $item['name']) ?></strong></td>
              <td class="text-muted"><?= htmlspecialchars($item['sku'] ?? '—') ?></td>
              <td><?= $item['quantity'] ?></td>
              <td><?= number_format($item['price'], 2) ?> MAD</td>
              <td><strong><?= number_format($item['total'], 2) ?> MAD</strong></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div style="padding:16px 20px;border-top:1px solid var(--border);">
        <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:.9rem;">
          <span>Sous-total</span><span><?= number_format($order['subtotal'], 2) ?> MAD</span>
        </div>
        <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:.9rem;">
          <span>Livraison</span><span><?= $order['shipping_cost'] > 0 ? number_format($order['shipping_cost'], 2) . ' MAD' : 'Gratuite' ?></span>
        </div>
        <div style="display:flex;justify-content:space-between;font-size:1.1rem;font-weight:700;border-top:1px solid var(--border);padding-top:10px;margin-top:4px;">
          <span>TOTAL</span><span style="color:var(--gold);"><?= number_format($order['total'], 2) ?> MAD</span>
        </div>
      </div>
    </div>

    <!-- Update Status -->
    <div class="admin-card">
      <div class="admin-card-header"><h2 class="admin-card-title">Modifier le statut</h2></div>
      <div class="admin-card-body">
        <form method="POST" action="/admin/commandes/statut" class="flex gap-3">
          <input type="hidden" name="id" value="<?= $order['id'] ?>">
          <input type="hidden" name="order_number" value="<?= $order['order_number'] ?>">
          <select name="status" class="form-select">
            <?php
            $statuses = ['pending' => 'En attente', 'confirmed' => 'Confirmée', 'processing' => 'En préparation',
                         'shipped' => 'Expédiée', 'delivered' => 'Livrée', 'cancelled' => 'Annulée', 'refunded' => 'Remboursée'];
            foreach ($statuses as $s => $label): ?>
              <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="btn btn-gold">Mettre à jour</button>
        </form>
        <?php if (!empty($_GET['updated'])): ?>
          <p class="text-muted" style="margin-top:8px;font-size:.85rem;">✅ Statut mis à jour.</p>
        <?php endif; ?>
      </div>
    </div>

  </div>

  <!-- Right column -->
  <div style="display:flex;flex-direction:column;gap:20px;">

    <!-- Customer Info -->
    <div class="admin-card">
      <div class="admin-card-header"><h2 class="admin-card-title">Informations client</h2></div>
      <div class="admin-card-body">
        <p style="font-size:.9rem;line-height:1.8;color:var(--text);">
          <strong><?= htmlspecialchars($order['shipping_first_name'] . ' ' . $order['shipping_last_name']) ?></strong><br>
          📧 <?= htmlspecialchars($order['shipping_email']) ?><br>
          📱 <?= htmlspecialchars($order['shipping_phone']) ?><br>
          📍 <?= htmlspecialchars($order['shipping_address']) ?>, <?= htmlspecialchars($order['shipping_city']) ?>
          <?php if ($order['shipping_notes']): ?>
          <br><em style="color:var(--muted);">Note: <?= htmlspecialchars($order['shipping_notes']) ?></em>
          <?php endif; ?>
        </p>
        <div style="margin-top:12px;display:flex;gap:8px;">
          <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $order['shipping_phone']) ?>"
             class="btn btn-outline btn-sm" target="_blank">💬 WhatsApp</a>
          <a href="mailto:<?= htmlspecialchars($order['shipping_email']) ?>" class="btn btn-outline btn-sm">📧 Email</a>
        </div>
      </div>
    </div>

    <!-- Payment -->
    <div class="admin-card">
      <div class="admin-card-header"><h2 class="admin-card-title">Paiement</h2></div>
      <div class="admin-card-body">
        <p style="font-size:.9rem;line-height:1.8;">
          <strong>Mode:</strong>
          <?= match($order['payment_method']) {
            'cod'           => '💵 Paiement à la livraison',
            'bank_transfer' => '🏦 Virement bancaire',
            'whatsapp'      => '💬 Commande WhatsApp',
            default         => ucfirst($order['payment_method'])
          } ?><br>
          <strong>Statut:</strong> <span class="badge badge-<?= $order['payment_status'] ?>"><?= ucfirst($order['payment_status']) ?></span><br>
          <strong>Langue:</strong> <?= strtoupper($order['lang']) ?>
        </p>
      </div>
    </div>

  </div>
</div>

<style>
.order-admin-header { display: flex; align-items: flex-start; justify-content: space-between; }
.order-admin-grid { display: grid; grid-template-columns: 1fr 320px; gap: 20px; align-items: start; }
.breadcrumb-link { color: var(--gold); text-decoration: none; font-size: .875rem; }
.breadcrumb-link:hover { text-decoration: underline; }
@media (max-width: 900px) { .order-admin-grid { grid-template-columns: 1fr; } }
</style>
