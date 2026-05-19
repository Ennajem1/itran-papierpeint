<!-- src/Views/pages/account/dashboard.php -->
<section class="account-section">
  <div class="container">
    <div class="account-layout">

      <!-- Sidebar -->
      <?php require BASE_PATH . '/src/Views/pages/account/_sidebar.php'; ?>

      <!-- Main Content -->
      <div class="account-main">

        <?php if (isset($_GET['welcome'])): ?>
          <div class="alert alert-success" style="margin-bottom:24px;">
            🎉 Bienvenue chez Itran Papier Peint, <?= htmlspecialchars($customer['first_name']) ?> !
          </div>
        <?php endif; ?>

        <!-- Welcome Banner -->
        <div class="account-welcome">
          <div class="welcome-text">
            <h1 class="account-page-title">Bonjour, <?= htmlspecialchars($customer['first_name']) ?> 👋</h1>
            <p class="account-page-subtitle">Bienvenue dans votre espace personnel Itran Papier Peint.</p>
          </div>
          <div class="welcome-stats">
            <div class="welcome-stat">
              <span class="stat-number"><?= count($orders) ?></span>
              <span class="stat-label">Commandes</span>
            </div>
            <div class="welcome-stat">
              <span class="stat-number"><?= number_format($customer['total_spent'] ?? 0, 0) ?></span>
              <span class="stat-label">MAD dépensés</span>
            </div>
          </div>
        </div>

        <!-- Recent Orders -->
        <div class="account-card">
          <div class="account-card-header">
            <h2 class="account-card-title">Mes commandes récentes</h2>
            <a href="/mon-compte/commandes" class="link-gold">Voir tout</a>
          </div>

          <?php if (empty($orders)): ?>
            <div class="empty-state">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="empty-icon"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
              <p>Vous n'avez pas encore passé de commande.</p>
              <a href="/categorie/salon" class="btn btn-primary btn-sm">Découvrir nos collections</a>
            </div>
          <?php else: ?>
            <div class="orders-table-wrap">
              <table class="orders-table">
                <thead>
                  <tr>
                    <th>Commande</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Total</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach (array_slice($orders, 0, 5) as $order): ?>
                  <tr>
                    <td><strong>#<?= htmlspecialchars($order['order_number']) ?></strong></td>
                    <td><?= date('d/m/Y', strtotime($order['created_at'])) ?></td>
                    <td><span class="status-badge status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
                    <td><?= number_format($order['total'], 2) ?> MAD</td>
                    <td><a href="/mon-compte/commande/<?= $order['order_number'] ?>" class="btn btn-ghost btn-xs">Voir →</a></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>

        <!-- Quick Links -->
        <div class="quick-links-grid">
          <a href="/mon-compte/profil" class="quick-link-card">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="quick-link-icon"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            <span>Modifier mon profil</span>
          </a>
          <a href="/mon-compte/favoris" class="quick-link-card">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="quick-link-icon"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
            <span>Mes favoris</span>
          </a>
          <a href="/calculateur" class="quick-link-card">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="quick-link-icon"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="12" y2="14"/></svg>
            <span>Estimateur de rouleaux</span>
          </a>
          <a href="/contact" class="quick-link-card">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="quick-link-icon"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <span>Contacter le support</span>
          </a>
        </div>

      </div><!-- /.account-main -->
    </div>
  </div>
</section>

<style>
.account-section { padding: 48px 0 80px; background: var(--cream-bg, #fdf8f0); min-height: calc(100vh - 80px); }
.account-layout { display: grid; grid-template-columns: 260px 1fr; gap: 32px; align-items: start; }
.account-sidebar { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,.06); position: sticky; top: 100px; }
.account-main { display: flex; flex-direction: column; gap: 24px; }
.account-welcome { background: linear-gradient(135deg, #1a1209 0%, #3d2b0f 100%); border-radius: 12px; padding: 28px 32px; display: flex; align-items: center; justify-content: space-between; gap: 20px; }
.welcome-text .account-page-title { color: #fff; font-family: 'Playfair Display', serif; font-size: 1.6rem; margin: 0 0 6px; }
.welcome-text .account-page-subtitle { color: #c4b49a; margin: 0; }
.welcome-stats { display: flex; gap: 32px; }
.welcome-stat { text-align: center; }
.stat-number { display: block; font-size: 2rem; font-weight: 700; color: #c9a96e; font-family: 'Playfair Display', serif; }
.stat-label { font-size: .8rem; color: #c4b49a; text-transform: uppercase; letter-spacing: .5px; }
.account-card { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,.06); }
.account-card-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
.account-card-title { font-family: 'Playfair Display', serif; font-size: 1.2rem; color: #1a1209; margin: 0; }
.empty-state { text-align: center; padding: 40px 20px; color: #6b5a3a; }
.empty-icon { width: 48px; height: 48px; margin: 0 auto 12px; display: block; color: #c4b49a; }
.orders-table-wrap { overflow-x: auto; }
.orders-table { width: 100%; border-collapse: collapse; font-size: .9rem; }
.orders-table th { padding: 10px 12px; background: #fdf8f0; color: #6b5a3a; font-weight: 600; text-align: left; border-bottom: 2px solid #e8d5b0; }
.orders-table td { padding: 12px; border-bottom: 1px solid #f0e6d0; color: #1a1209; }
.status-badge { padding: 4px 10px; border-radius: 999px; font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; }
.status-pending { background: #fef3c7; color: #92400e; }
.status-confirmed, .status-processing { background: #dbeafe; color: #1d4ed8; }
.status-shipped { background: #e0f2fe; color: #0369a1; }
.status-delivered { background: #dcfce7; color: #15803d; }
.status-cancelled, .status-refunded { background: #fef2f2; color: #dc2626; }
.quick-links-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
.quick-link-card { background: #fff; border-radius: 12px; padding: 20px 16px; display: flex; flex-direction: column; align-items: center; gap: 12px; text-decoration: none; color: #1a1209; box-shadow: 0 2px 12px rgba(0,0,0,.06); transition: transform .2s, box-shadow .2s; text-align: center; font-size: .875rem; font-weight: 500; }
.quick-link-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.12); color: #c9a96e; }
.quick-link-icon { width: 32px; height: 32px; color: #c9a96e; }
.btn-xs { padding: 4px 12px; font-size: .8rem; }
.btn-sm { padding: 8px 18px; font-size: .875rem; }
@media (max-width: 900px) { .account-layout { grid-template-columns: 1fr; } .account-sidebar { position: static; } .quick-links-grid { grid-template-columns: repeat(2, 1fr); } .welcome-stats { display: none; } }
@media (max-width: 500px) { .quick-links-grid { grid-template-columns: 1fr 1fr; } }
</style>
