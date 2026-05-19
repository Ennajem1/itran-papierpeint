<!-- src/Views/pages/admin/dashboard.php -->

<!-- Stats Grid -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon stat-icon-gold">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
    </div>
    <div class="stat-info">
      <div class="stat-number"><?= $stats['orders_today'] ?></div>
      <div class="stat-label">Commandes aujourd'hui</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon stat-icon-green">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
    </div>
    <div class="stat-info">
      <div class="stat-number"><?= number_format($stats['revenue_month'], 0) ?></div>
      <div class="stat-label">MAD ce mois</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon stat-icon-blue">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>
    </div>
    <div class="stat-info">
      <div class="stat-number"><?= $stats['products_total'] ?></div>
      <div class="stat-label">Produits actifs</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon stat-icon-purple">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    </div>
    <div class="stat-info">
      <div class="stat-number"><?= $stats['customers'] ?></div>
      <div class="stat-label">Clients inscrits</div>
    </div>
  </div>
</div>

<!-- Alerts Row -->
<?php if ($stats['low_stock'] > 0 || $stats['pending_reviews'] > 0 || $stats['new_inquiries'] > 0): ?>
<div class="alerts-row">
  <?php if ($stats['low_stock'] > 0): ?>
    <div class="mini-alert mini-alert-orange">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
      <strong><?= $stats['low_stock'] ?> produit(s)</strong> en stock faible
      <a href="/admin/produits?stock=low" class="mini-alert-link">Voir →</a>
    </div>
  <?php endif; ?>
  <?php if ($stats['pending_reviews'] > 0): ?>
    <div class="mini-alert mini-alert-blue">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
      <strong><?= $stats['pending_reviews'] ?> avis</strong> en attente de modération
    </div>
  <?php endif; ?>
  <?php if ($stats['new_inquiries'] > 0): ?>
    <div class="mini-alert mini-alert-gold">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
      <strong><?= $stats['new_inquiries'] ?> message(s)</strong> non lus
      <a href="/admin/messages" class="mini-alert-link">Lire →</a>
    </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<!-- Two Column Layout -->
<div class="dashboard-grid">

  <!-- Recent Orders -->
  <div class="admin-card">
    <div class="admin-card-header">
      <h2 class="admin-card-title">Dernières commandes</h2>
      <a href="/admin/commandes" class="btn btn-outline btn-sm">Voir tout</a>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>N° Commande</th>
            <th>Client</th>
            <th>Total</th>
            <th>Statut</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentOrders as $o): ?>
          <tr>
            <td><strong style="color:var(--gold);">#<?= htmlspecialchars($o['order_number']) ?></strong></td>
            <td><?= htmlspecialchars($o['customer_name']) ?></td>
            <td><strong><?= number_format($o['total'], 2) ?> MAD</strong></td>
            <td><span class="badge badge-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
            <td><a href="/admin/commandes/<?= $o['order_number'] ?>" class="btn btn-outline btn-xs">Voir</a></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($recentOrders)): ?>
          <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:32px;">Aucune commande pour l'instant.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Recent Inquiries -->
  <div class="admin-card">
    <div class="admin-card-header">
      <h2 class="admin-card-title">Messages récents</h2>
      <a href="/admin/messages" class="btn btn-outline btn-sm">Voir tout</a>
    </div>
    <?php foreach ($recentInquiries as $inq): ?>
    <div class="inquiry-row">
      <div class="inquiry-type">
        <span class="badge badge-<?= $inq['status'] ?>"><?= $inq['type'] ?></span>
      </div>
      <div class="inquiry-info">
        <strong><?= htmlspecialchars($inq['name']) ?></strong>
        <span><?= htmlspecialchars(mb_substr($inq['subject'] ?? $inq['message'], 0, 50)) ?>…</span>
      </div>
      <div class="inquiry-date text-muted" style="font-size:.75rem;"><?= date('d/m', strtotime($inq['created_at'])) ?></div>
    </div>
    <?php endforeach; ?>
    <?php if (empty($recentInquiries)): ?>
      <p style="text-align:center;color:var(--muted);padding:32px;">Aucun message pour l'instant.</p>
    <?php endif; ?>
  </div>

</div>

<!-- Quick Actions -->
<div class="quick-actions">
  <h2 class="admin-card-title" style="margin-bottom:16px;">Actions rapides</h2>
  <div class="quick-actions-grid">
    <a href="/admin/produits/nouveau" class="quick-action-card">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
      Ajouter un produit
    </a>
    <a href="/admin/blog/nouveau" class="quick-action-card">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
      Écrire un article
    </a>
    <a href="/admin/commandes?status=pending" class="quick-action-card">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
      Commandes en attente
    </a>
    <a href="/admin/messages?status=new" class="quick-action-card">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
      Messages non lus
    </a>
  </div>
</div>

<style>
.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 24px; }
.stat-card { background: var(--white); border-radius: 12px; padding: 20px 24px; display: flex; align-items: center; gap: 16px; box-shadow: 0 1px 8px rgba(0,0,0,.06); }
.stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.stat-icon svg { width: 24px; height: 24px; }
.stat-icon-gold { background: rgba(201,169,110,.15); color: var(--gold); }
.stat-icon-green { background: rgba(22,163,74,.1); color: #16a34a; }
.stat-icon-blue { background: rgba(37,99,235,.1); color: #2563eb; }
.stat-icon-purple { background: rgba(124,58,237,.1); color: #7c3aed; }
.stat-number { font-size: 1.8rem; font-weight: 700; color: var(--dark); font-family: 'Playfair Display', serif; line-height: 1; }
.stat-label { font-size: .78rem; color: var(--muted); margin-top: 4px; font-weight: 500; }
.alerts-row { display: flex; gap: 12px; margin-bottom: 24px; flex-wrap: wrap; }
.mini-alert { display: flex; align-items: center; gap: 8px; padding: 10px 16px; border-radius: 8px; font-size: .85rem; flex: 1; min-width: 200px; }
.mini-alert-orange { background: #fff7ed; border: 1px solid #fed7aa; color: #9a3412; }
.mini-alert-blue { background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; }
.mini-alert-gold { background: #fdf8f0; border: 1px solid var(--border); color: #92400e; }
.mini-alert-link { margin-left: auto; font-weight: 700; text-decoration: none; color: inherit; }
.dashboard-grid { display: grid; grid-template-columns: 1fr 380px; gap: 20px; margin-bottom: 24px; }
.inquiry-row { display: flex; align-items: flex-start; gap: 12px; padding: 14px 20px; border-bottom: 1px solid #f5ede0; }
.inquiry-info { display: flex; flex-direction: column; gap: 2px; flex: 1; font-size: .85rem; }
.inquiry-info strong { color: var(--dark); }
.inquiry-info span { color: var(--muted); }
.quick-actions { background: var(--white); border-radius: 12px; padding: 24px; box-shadow: 0 1px 8px rgba(0,0,0,.06); }
.quick-actions-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
.quick-action-card { display: flex; flex-direction: column; align-items: center; gap: 10px; padding: 20px 16px; border-radius: 10px; border: 1.5px solid var(--border); text-decoration: none; color: var(--text); font-size: .85rem; font-weight: 500; text-align: center; transition: all .15s; }
.quick-action-card svg { width: 28px; height: 28px; color: var(--gold); }
.quick-action-card:hover { border-color: var(--gold); background: rgba(201,169,110,.05); color: var(--gold); transform: translateY(-2px); }
@media (max-width: 1100px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } .dashboard-grid { grid-template-columns: 1fr; } .quick-actions-grid { grid-template-columns: repeat(2, 1fr); } }
</style>
