<!-- src/Views/pages/account/profile.php -->
<section class="account-section">
  <div class="container">
    <div class="account-layout">
      <?php require BASE_PATH . '/src/Views/pages/account/_sidebar.php'; ?>
      <div class="account-main">

        <?php if ($success): ?>
          <div class="alert alert-success">✅ Vos modifications ont été enregistrées.</div>
        <?php endif; ?>
        <?php if ($error === 'invalid'): ?>
          <div class="alert alert-error">Erreur lors de la sauvegarde. Vérifiez les champs.</div>
        <?php endif; ?>

        <div class="account-card">
          <div class="account-card-header">
            <h1 class="account-card-title">Mon Profil</h1>
          </div>

          <form method="POST" action="/mon-compte/profil/sauvegarder" class="profile-form">

            <div class="form-section-title">Informations personnelles</div>
            <div class="form-row">
              <div class="form-group">
                <label class="form-label">Prénom</label>
                <input type="text" name="first_name" class="form-input"
                       value="<?= htmlspecialchars($customer['first_name'] ?? '') ?>" required>
              </div>
              <div class="form-group">
                <label class="form-label">Nom</label>
                <input type="text" name="last_name" class="form-input"
                       value="<?= htmlspecialchars($customer['last_name'] ?? '') ?>" required>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label class="form-label">Téléphone</label>
                <input type="tel" name="phone" class="form-input"
                       value="<?= htmlspecialchars($customer['phone'] ?? '') ?>" placeholder="+212 6 00 00 00 00">
              </div>
              <div class="form-group">
                <label class="form-label">WhatsApp</label>
                <input type="tel" name="whatsapp" class="form-input"
                       value="<?= htmlspecialchars($customer['whatsapp'] ?? '') ?>" placeholder="+212 6 00 00 00 00">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label class="form-label">Ville</label>
                <input type="text" name="city" class="form-input"
                       value="<?= htmlspecialchars($customer['city'] ?? '') ?>" placeholder="Casablanca">
              </div>
              <div class="form-group">
                <label class="form-label">Adresse de livraison</label>
                <input type="text" name="address" class="form-input"
                       value="<?= htmlspecialchars($customer['address'] ?? '') ?>" placeholder="N° rue, quartier">
              </div>
            </div>

            <label class="checkbox-label" style="margin-top: 4px;">
              <input type="checkbox" name="newsletter" value="1"
                     <?= ($customer['newsletter'] ?? 0) ? 'checked' : '' ?>>
              Recevoir les offres et nouveautés par email
            </label>

            <hr class="form-divider">
            <div class="form-section-title">Changer le mot de passe <span style="color:#8a7a5a;font-weight:400;">(laisser vide pour ne pas changer)</span></div>

            <div class="form-row">
              <div class="form-group">
                <label class="form-label">Nouveau mot de passe</label>
                <div class="input-with-toggle">
                  <input type="password" name="new_password" id="new_password" class="form-input"
                         placeholder="Min. 8 caractères" minlength="8" autocomplete="new-password">
                  <button type="button" class="toggle-password" onclick="togglePassword('new_password')">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                  </button>
                </div>
              </div>
            </div>

            <div class="profile-actions">
              <button type="submit" class="btn btn-primary">Sauvegarder les modifications</button>
              <a href="/mon-compte" class="btn btn-ghost">Annuler</a>
            </div>
          </form>
        </div>

        <!-- Account Info Card -->
        <div class="account-card">
          <div class="account-card-header">
            <h2 class="account-card-title">Informations du compte</h2>
          </div>
          <div class="info-grid">
            <div class="info-item">
              <span class="info-label">Email</span>
              <span class="info-value"><?= htmlspecialchars($customer['email'] ?? '') ?></span>
            </div>
            <div class="info-item">
              <span class="info-label">Type de compte</span>
              <span class="info-value"><?= ucfirst($customer['customer_type'] ?? 'b2c') ?></span>
            </div>
            <div class="info-item">
              <span class="info-label">Membre depuis</span>
              <span class="info-value"><?= date('F Y', strtotime($customer['created_at'] ?? 'now')) ?></span>
            </div>
            <div class="info-item">
              <span class="info-label">Dernière connexion</span>
              <span class="info-value"><?= $customer['last_login'] ? date('d/m/Y H:i', strtotime($customer['last_login'])) : 'N/A' ?></span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<style>
.form-section-title { font-weight: 600; color: #1a1209; margin: 0 0 16px; font-size: .9rem; text-transform: uppercase; letter-spacing: .5px; }
.form-divider { border: none; border-top: 1px solid #e8d5b0; margin: 24px 0; }
.profile-form { display: flex; flex-direction: column; gap: 16px; }
.profile-actions { display: flex; gap: 12px; align-items: center; margin-top: 8px; }
.info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.info-item { display: flex; flex-direction: column; gap: 4px; }
.info-label { font-size: .75rem; color: #8a7a5a; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; }
.info-value { font-size: .95rem; color: #1a1209; font-weight: 500; }
</style>
<script>
function togglePassword(id) { const el = document.getElementById(id); el.type = el.type === 'password' ? 'text' : 'password'; }
</script>
