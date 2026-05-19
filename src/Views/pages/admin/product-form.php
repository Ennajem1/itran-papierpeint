<!-- src/Views/pages/admin/product-form.php -->
<div class="admin-card mb-6">
  <div class="admin-card-header">
    <h2 class="admin-card-title"><?= $product ? 'Modifier le produit' : 'Nouveau produit' ?></h2>
    <a href="/admin/produits" class="btn btn-outline btn-sm">← Retour</a>
  </div>
  <div class="admin-card-body">
    <form method="POST" action="/admin/produits/sauvegarder" enctype="multipart/form-data">
      <?php if ($product): ?>
        <input type="hidden" name="id" value="<?= $product['id'] ?>">
      <?php endif; ?>

      <!-- Names -->
      <div class="form-section">
        <h3 class="form-section-title">Nom du produit</h3>
        <div class="form-row form-row-3">
          <div class="form-group">
            <label class="form-label">Français *</label>
            <input type="text" name="name_fr" class="form-input"
                   value="<?= htmlspecialchars($product['name_fr'] ?? '') ?>" required placeholder="Papier peint floral doré">
          </div>
          <div class="form-group">
            <label class="form-label">Arabe</label>
            <input type="text" name="name_ar" class="form-input" dir="rtl"
                   value="<?= htmlspecialchars($product['name_ar'] ?? '') ?>" placeholder="ورق جدار زهري ذهبي">
          </div>
          <div class="form-group">
            <label class="form-label">Anglais</label>
            <input type="text" name="name_en" class="form-input"
                   value="<?= htmlspecialchars($product['name_en'] ?? '') ?>" placeholder="Golden Floral Wallpaper">
          </div>
        </div>
      </div>

      <!-- SKU & Category -->
      <div class="form-section">
        <div class="form-row form-row-2">
          <div class="form-group">
            <label class="form-label">SKU *</label>
            <input type="text" name="sku" class="form-input"
                   value="<?= htmlspecialchars($product['sku'] ?? '') ?>" placeholder="IPP-001" required>
          </div>
          <div class="form-group">
            <label class="form-label">Catégorie</label>
            <select name="category_id" class="form-select">
              <option value="">— Sélectionner —</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name_fr']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>

      <!-- Description -->
      <div class="form-section">
        <h3 class="form-section-title">Description</h3>
        <div class="form-group mb-4">
          <label class="form-label">Description courte (fr)</label>
          <input type="text" name="short_desc_fr" class="form-input"
                 value="<?= htmlspecialchars($product['short_desc_fr'] ?? '') ?>" placeholder="Description courte, max 160 caractères">
        </div>
        <div class="form-group">
          <label class="form-label">Description complète (fr)</label>
          <textarea name="desc_fr" class="form-textarea" rows="5" placeholder="Description détaillée du produit…"><?= htmlspecialchars($product['desc_fr'] ?? '') ?></textarea>
        </div>
      </div>

      <!-- Pricing -->
      <div class="form-section">
        <h3 class="form-section-title">Prix & Stock</h3>
        <div class="form-row form-row-3">
          <div class="form-group">
            <label class="form-label">Prix (MAD) *</label>
            <input type="number" name="price" class="form-input" step="0.01" min="0"
                   value="<?= $product['price'] ?? '' ?>" required placeholder="299.00">
          </div>
          <div class="form-group">
            <label class="form-label">Prix promo (MAD)</label>
            <input type="number" name="price_promo" class="form-input" step="0.01" min="0"
                   value="<?= $product['price_promo'] ?? '' ?>" placeholder="Laisser vide si pas de promo">
          </div>
          <div class="form-group">
            <label class="form-label">Prix B2B (MAD)</label>
            <input type="number" name="price_b2b" class="form-input" step="0.01" min="0"
                   value="<?= $product['price_b2b'] ?? '' ?>" placeholder="Tarif professionnel">
          </div>
        </div>
        <div class="form-row form-row-2" style="margin-top:12px;">
          <div class="form-group">
            <label class="form-label">Stock (rouleaux)</label>
            <input type="number" name="stock_qty" class="form-input" min="0"
                   value="<?= $product['stock_qty'] ?? 0 ?>" placeholder="0">
          </div>
          <div class="form-group">
            <label class="form-label">Marque / Brand</label>
            <input type="text" name="brand" class="form-input"
                   value="<?= htmlspecialchars($product['brand'] ?? '') ?>" placeholder="Itran Decor">
          </div>
        </div>
      </div>

      <!-- Technical Specs -->
      <div class="form-section">
        <h3 class="form-section-title">Spécifications techniques</h3>
        <div class="form-row form-row-3">
          <div class="form-group">
            <label class="form-label">Matière</label>
            <input type="text" name="material" class="form-input"
                   value="<?= htmlspecialchars($product['material'] ?? '') ?>" placeholder="Vinyle, Intissé, Papier…">
          </div>
          <div class="form-group">
            <label class="form-label">Largeur rouleau (cm)</label>
            <input type="number" name="roll_width_cm" class="form-input" step="0.01"
                   value="<?= $product['roll_width_cm'] ?? 53 ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Longueur rouleau (m)</label>
            <input type="number" name="roll_length_m" class="form-input" step="0.01"
                   value="<?= $product['roll_length_m'] ?? 10 ?>">
          </div>
        </div>
        <div class="form-row form-row-2" style="margin-top:12px;">
          <div class="form-group">
            <label class="form-label">Pays d'origine</label>
            <input type="text" name="country_origin" class="form-input"
                   value="<?= htmlspecialchars($product['country_origin'] ?? 'Maroc') ?>">
          </div>
        </div>
      </div>

      <!-- Image -->
      <div class="form-section">
        <h3 class="form-section-title">Image principale</h3>
        <?php if (!empty($images)): ?>
          <div class="existing-images">
            <?php foreach ($images as $img): ?>
              <img src="/assets/img/products/<?= htmlspecialchars($img['filename']) ?>"
                   alt="" style="width:80px;height:80px;object-fit:cover;border-radius:8px;border:2px solid <?= $img['is_primary'] ? 'var(--gold)' : 'var(--border)' ?>;">
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <input type="file" name="image" class="form-input" accept="image/*" style="padding:8px;">
        <p class="text-muted" style="font-size:.78rem;margin-top:4px;">JPG, PNG ou WebP — max 5MB. La nouvelle image remplacera l'image principale.</p>
      </div>

      <!-- SEO -->
      <div class="form-section">
        <h3 class="form-section-title">SEO (Français)</h3>
        <div class="form-row form-row-2">
          <div class="form-group">
            <label class="form-label">Meta title <span class="text-muted">(max 70 car.)</span></label>
            <input type="text" name="meta_title_fr" class="form-input" maxlength="70"
                   value="<?= htmlspecialchars($product['meta_title_fr'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Meta description <span class="text-muted">(max 160 car.)</span></label>
            <input type="text" name="meta_desc_fr" class="form-input" maxlength="160"
                   value="<?= htmlspecialchars($product['meta_desc_fr'] ?? '') ?>">
          </div>
        </div>
      </div>

      <!-- Flags -->
      <div class="form-section">
        <h3 class="form-section-title">Options</h3>
        <div class="flags-grid">
          <label class="form-check"><input type="checkbox" name="is_active" value="1" <?= ($product['is_active'] ?? 1) ? 'checked' : '' ?>> Produit actif</label>
          <label class="form-check"><input type="checkbox" name="is_featured" value="1" <?= ($product['is_featured'] ?? 0) ? 'checked' : '' ?>> Produit vedette (homepage)</label>
          <label class="form-check"><input type="checkbox" name="is_new" value="1" <?= ($product['is_new'] ?? 1) ? 'checked' : '' ?>> Nouveau produit</label>
          <label class="form-check"><input type="checkbox" name="is_sample_available" value="1" <?= ($product['is_sample_available'] ?? 1) ? 'checked' : '' ?>> Échantillon disponible</label>
        </div>
      </div>

      <!-- Submit -->
      <div class="form-actions">
        <button type="submit" class="btn btn-gold">
          <?= $product ? '💾 Sauvegarder les modifications' : '✅ Créer le produit' ?>
        </button>
        <a href="/admin/produits" class="btn btn-outline">Annuler</a>
      </div>
    </form>
  </div>
</div>

<style>
.form-section { margin-bottom: 28px; padding-bottom: 28px; border-bottom: 1px solid var(--border); }
.form-section:last-child { border-bottom: none; }
.form-section-title { font-weight: 700; color: var(--dark); margin-bottom: 16px; font-size: .875rem; text-transform: uppercase; letter-spacing: .5px; }
.flags-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
.form-actions { display: flex; gap: 12px; align-items: center; padding-top: 8px; }
.existing-images { display: flex; gap: 8px; margin-bottom: 12px; flex-wrap: wrap; }
</style>
