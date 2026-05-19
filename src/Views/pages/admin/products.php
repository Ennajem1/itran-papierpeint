<!-- src/Views/pages/admin/products.php -->
<div class="admin-card-header mb-4" style="background:var(--white);border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,.06);padding:20px 24px;">
  <div class="flex items-center gap-3">
    <form method="GET" class="search-bar">
      <input type="text" name="q" class="search-input" placeholder="Rechercher un produit…" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
      <button type="submit" class="btn btn-outline btn-sm">Chercher</button>
    </form>
  </div>
  <a href="/admin/produits/nouveau" class="btn btn-gold">+ Ajouter un produit</a>
</div>

<div class="admin-card">
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th style="width:60px;">Image</th>
          <th>Produit</th>
          <th>SKU</th>
          <th>Prix</th>
          <th>Stock</th>
          <th>Statut</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
          <td>
            <?php if ($p['primary_image']): ?>
              <img src="/assets/img/products/<?= htmlspecialchars($p['primary_image']) ?>" alt="" class="product-thumb">
            <?php else: ?>
              <div class="product-thumb" style="background:#f5ede0;display:flex;align-items:center;justify-content:center;">
                <svg viewBox="0 0 24 24" fill="none" stroke="#c4b49a" stroke-width="1.5" width="20"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-5-5L5 21"/></svg>
              </div>
            <?php endif; ?>
          </td>
          <td>
            <strong><?= htmlspecialchars($p['name_fr']) ?></strong>
            <?php if ($p['is_featured']): ?><span class="badge badge-active" style="margin-left:6px;">⭐ Vedette</span><?php endif; ?>
            <?php if ($p['is_new']): ?><span class="badge badge-pending" style="margin-left:4px;">Nouveau</span><?php endif; ?>
          </td>
          <td class="text-muted"><?= htmlspecialchars($p['sku']) ?></td>
          <td>
            <strong><?= number_format($p['price'], 2) ?> MAD</strong>
            <?php if ($p['price_promo']): ?>
              <span class="text-danger" style="font-size:.75rem;display:block;"><?= number_format($p['price_promo'], 2) ?> promo</span>
            <?php endif; ?>
          </td>
          <td>
            <span style="color: <?= $p['stock_qty'] <= 5 ? 'var(--danger)' : ($p['stock_qty'] <= 20 ? '#92400e' : 'var(--success)') ?>; font-weight:600;">
              <?= $p['stock_qty'] ?>
            </span>
          </td>
          <td><span class="badge badge-<?= $p['is_active'] ? 'active' : 'inactive' ?>"><?= $p['is_active'] ? 'Actif' : 'Inactif' ?></span></td>
          <td>
            <div class="flex gap-2">
              <a href="/admin/produits/<?= $p['id'] ?>/modifier" class="btn btn-outline btn-xs">Modifier</a>
              <a href="/produit/<?= htmlspecialchars($p['slug_fr']) ?>" target="_blank" class="btn btn-outline btn-xs">Voir</a>
              <form method="POST" action="/admin/produits/toggle" style="display:inline;" onsubmit="return confirm('Changer le statut ?')">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <button type="submit" class="btn btn-outline btn-xs"><?= $p['is_active'] ? 'Désactiver' : 'Activer' ?></button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($products)): ?>
          <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--muted);">Aucun produit trouvé.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Pagination -->
<?php if ($pages > 1): ?>
<div class="pagination">
  <?php for ($i = 1; $i <= $pages; $i++): ?>
    <a href="?page=<?= $i ?><?= $search ? '&q=' . urlencode($search) : '' ?>"
       class="page-link <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
  <?php endfor; ?>
</div>
<?php endif; ?>
