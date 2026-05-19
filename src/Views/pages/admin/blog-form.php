<!-- src/Views/pages/admin/blog-form.php -->
<div class="admin-card">
  <div class="admin-card-header">
    <h2 class="admin-card-title"><?= $post ? 'Modifier l\'article' : 'Nouvel article' ?></h2>
    <a href="/admin/blog" class="btn btn-outline btn-sm">← Retour</a>
  </div>
  <div class="admin-card-body">
    <form method="POST" action="/admin/blog/sauvegarder" enctype="multipart/form-data">
      <?php if ($post): ?>
        <input type="hidden" name="id" value="<?= $post['id'] ?>">
      <?php endif; ?>

      <div class="form-section">
        <h3 class="form-section-title">Titres</h3>
        <div class="form-group mb-4">
          <label class="form-label">Titre (Français) *</label>
          <input type="text" name="title_fr" class="form-input" required
                 value="<?= htmlspecialchars($post['title_fr'] ?? '') ?>" placeholder="Comment choisir son papier peint...">
        </div>
        <div class="form-row form-row-2">
          <div class="form-group">
            <label class="form-label">Titre (Arabe)</label>
            <input type="text" name="title_ar" class="form-input" dir="rtl" value="<?= htmlspecialchars($post['title_ar'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Titre (Anglais)</label>
            <input type="text" name="title_en" class="form-input" value="<?= htmlspecialchars($post['title_en'] ?? '') ?>">
          </div>
        </div>
      </div>

      <div class="form-section">
        <h3 class="form-section-title">Contenu</h3>
        <div class="form-group mb-4">
          <label class="form-label">Extrait / Résumé</label>
          <textarea name="excerpt_fr" class="form-textarea" rows="2" placeholder="Court résumé de l'article…"><?= htmlspecialchars($post['excerpt_fr'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Contenu complet (HTML autorisé)</label>
          <textarea name="content_fr" class="form-textarea" rows="14"
                    placeholder="<p>Contenu de l'article...</p>"><?= htmlspecialchars($post['content_fr'] ?? '') ?></textarea>
        </div>
      </div>

      <div class="form-section">
        <div class="form-row form-row-3">
          <div class="form-group">
            <label class="form-label">Auteur</label>
            <input type="text" name="author" class="form-input"
                   value="<?= htmlspecialchars($post['author'] ?? 'Équipe Itran') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Catégorie</label>
            <input type="text" name="category" class="form-input"
                   value="<?= htmlspecialchars($post['category'] ?? '') ?>" placeholder="Décoration, Tendances…">
          </div>
          <div class="form-group">
            <label class="form-label">Temps de lecture (min)</label>
            <input type="number" name="reading_time" class="form-input" min="1"
                   value="<?= $post['reading_time'] ?? 5 ?>">
          </div>
        </div>
      </div>

      <div class="form-section">
        <h3 class="form-section-title">Image à la une</h3>
        <?php if (!empty($post['featured_image'])): ?>
          <img src="/assets/img/blog/<?= htmlspecialchars($post['featured_image']) ?>"
               alt="" style="height:120px;border-radius:8px;object-fit:cover;margin-bottom:12px;">
        <?php endif; ?>
        <input type="file" name="featured_image" class="form-input" accept="image/*" style="padding:8px;">
      </div>

      <div class="form-section">
        <h3 class="form-section-title">SEO</h3>
        <div class="form-row form-row-2">
          <div class="form-group">
            <label class="form-label">Meta title</label>
            <input type="text" name="meta_title_fr" class="form-input" maxlength="70"
                   value="<?= htmlspecialchars($post['meta_title_fr'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Meta description</label>
            <input type="text" name="meta_desc_fr" class="form-input" maxlength="160"
                   value="<?= htmlspecialchars($post['meta_desc_fr'] ?? '') ?>">
          </div>
        </div>
      </div>

      <div class="form-section">
        <label class="form-check">
          <input type="checkbox" name="is_published" value="1" <?= ($post['is_published'] ?? 0) ? 'checked' : '' ?>>
          Publier cet article (visible sur le site)
        </label>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-gold"><?= $post ? '💾 Sauvegarder' : '✅ Créer l\'article' ?></button>
        <a href="/admin/blog" class="btn btn-outline">Annuler</a>
      </div>
    </form>
  </div>
</div>

<style>
.form-section { margin-bottom: 28px; padding-bottom: 28px; border-bottom: 1px solid var(--border); }
.form-section:last-child { border-bottom: none; }
.form-section-title { font-weight: 700; color: var(--dark); margin-bottom: 16px; font-size: .875rem; text-transform: uppercase; letter-spacing: .5px; }
.form-actions { display: flex; gap: 12px; align-items: center; }
</style>
