<!-- src/Views/pages/admin/orders.php -->
<div class="admin-card-header mb-4" style="background:var(--white);border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,.06);padding:16px 24px;">
  <div class="flex gap-2 flex-wrap">
    <?php
    $statuses = ['all' => 'Toutes', 'pending' => 'En attente', 'confirmed' => 'Confirmées',
                 'processing' => 'En préparation', 'shipped' => 'Expédiées', 'delivered' => 'Livrées', 'cancelled' => 'Annulées'];
    $currentStatus = $_GET['status'] ?? '';
    foreach ($statuses as $s => $label):
      $active = ($s === 'all' ? $currentStatus === '' : $currentStatus === $s);
    ?>
    <a href="/admin/commandes<?= $s !== 'all' ? '?status=' . $s : '' ?>"
       class="btn btn-sm <?= $active ? 'btn-gold' : 'btn-outline' ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </div>
  <div class="text-muted" style="font-size:.85rem;"><?= $total ?> commandes</div>
</div>

<div class="admin-card">
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>N° Commande</th>
          <th>Client</th>
          <th>Ville</th>
          <th>Paiement</th>
          <th>Total</th>
          <th>Date</th>
          <th>Statut</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
          <td><strong style="color:var(--gold);">#<?= htmlspecialchars($o['order_number']) ?></strong></td>
          <td>
            <strong><?= htmlspecialchars($o['shipping_first_name'] . ' ' . $o['shipping_last_name']) ?></strong>
            <span style="display:block;font-size:.75rem;color:var(--muted);"><?= htmlspecialchars($o['shipping_email']) ?></span>
          </td>
          <td><?= htmlspecialchars($o['shipping_city'] ?? '—') ?></td>
          <td>
            <span class="badge badge-<?= $o['payment_status'] ?>">
              <?= match($o['payment_method']) {
                'cod'           => 'Livraison',
                'bank_transfer' => 'Virement',
                'whatsapp'      => 'WhatsApp',
                default         => ucfirst($o['payment_method'])
              } ?>
            </span>
          </td>
          <td><strong><?= number_format($o['total'], 2) ?> MAD</strong></td>
          <td style="white-space:nowrap;font-size:.8rem;"><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
          <td><span class="badge badge-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
          <td><a href="/admin/commandes/<?= $o['order_number'] ?>" class="btn btn-outline btn-xs">Voir →</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($orders)): ?>
          <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--muted);">Aucune commande dans cette catégorie.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if ($pages > 1): ?>
<div class="pagination">
  <?php for ($i = 1; $i <= $pages; $i++): ?>
    <a href="?page=<?= $i ?><?= $status ? '&status=' . $status : '' ?>"
       class="page-link <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
  <?php endfor; ?>
</div>
<?php endif; ?>
