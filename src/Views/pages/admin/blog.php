<!-- src/Views/pages/admin/blog.php -->
<div class="admin-card-header mb-4" style="background:var(--white);border-radius:12px;box-shadow:0 1px 8px rgba(0,0,0,.06);padding:16px 24px;display:flex;align-items:center;justify-content:space-between;">
  <div class="text-muted"><?= count($posts) ?> article(s)</div>
  <a href="/admin/blog/nouveau" class="btn btn-gold">+ Nouvel article</a>
</div>

<div class="admin-card">
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Titre</th>
          <th>Auteur</th>
          <th>Catégorie</th>
          <th>Vues</th>
          <th>Date</th>
          <th>Statut</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($posts as $p): ?>
        <tr>
          <td><strong><?= htmlspecialchars($p['title_fr']) ?></strong></td>
          <td class="text-muted"><?= htmlspecialchars($p['author']) ?></td>
          <td class="text-muted"><?= htmlspecialchars($p['category'] ?? '—') ?></td>
          <td><?= number_format($p['views']) ?></td>
          <td style="font-size:.8rem;"><?= date('d/m/Y', strtotime($p['created_at'])) ?></td>
          <td>
            <span class="badge badge-<?= $p['is_published'] ? 'published' : 'draft' ?>">
              <?= $p['is_published'] ? 'Publié' : 'Brouillon' ?>
            </span>
          </td>
          <td>
            <div class="flex gap-2">
              <a href="/admin/blog/<?= $p['id'] ?>/modifier" class="btn btn-outline btn-xs">Modifier</a>
              <?php if ($p['is_published'] && $p['slug_fr']): ?>
                <a href="/blog/<?= htmlspecialchars($p['slug_fr']) ?>" target="_blank" class="btn btn-outline btn-xs">Voir</a>
              <?php endif; ?>
              <form method="POST" action="/admin/blog/supprimer" onsubmit="return confirm('Supprimer cet article ?')">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <button type="submit" class="btn btn-danger btn-xs">Supprimer</button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($posts)): ?>
          <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--muted);">Aucun article. <a href="/admin/blog/nouveau" class="text-gold">Créer le premier →</a></td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
