<!-- src/Views/pages/account/register.php -->
<section class="auth-section">
  <div class="auth-container">
    <div class="auth-card">
      <div class="auth-header">
        <img src="/assets/img/brand/logo.png" alt="Itran Papier Peint" class="auth-logo">
        <h1 class="auth-title">Créer un compte</h1>
        <p class="auth-subtitle">Rejoignez la communauté Itran Papier Peint</p>
      </div>

      <?php if ($error === 'invalid'): ?>
        <div class="alert alert-error">Veuillez vérifier vos informations (mot de passe min. 8 caractères).</div>
      <?php elseif ($error === 'email_taken'): ?>
        <div class="alert alert-error">Cette adresse email est déjà utilisée. <a href="/connexion" class="link-gold">Se connecter</a></div>
      <?php endif; ?>

      <form method="POST" action="/inscription/traiter" class="auth-form">
        <div class="form-row">
          <div class="form-group">
            <label for="first_name" class="form-label">Prénom</label>
            <input type="text" id="first_name" name="first_name" class="form-input" placeholder="Mohammed" required>
          </div>
          <div class="form-group">
            <label for="last_name" class="form-label">Nom</label>
            <input type="text" id="last_name" name="last_name" class="form-input" placeholder="Alaoui" required>
          </div>
        </div>

        <div class="form-group">
          <label for="email" class="form-label">Adresse email</label>
          <input type="email" id="email" name="email" class="form-input" placeholder="votre@email.com" required autocomplete="email">
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="phone" class="form-label">Téléphone</label>
            <input type="tel" id="phone" name="phone" class="form-input" placeholder="+212 6 00 00 00 00">
          </div>
          <div class="form-group">
            <label for="city" class="form-label">Ville</label>
            <input type="text" id="city" name="city" class="form-input" placeholder="Casablanca">
          </div>
        </div>

        <div class="form-group">
          <label for="password" class="form-label">Mot de passe <span style="color:#8a7a5a;font-weight:400;">(min. 8 caractères)</span></label>
          <div class="input-with-toggle">
            <input type="password" id="password" name="password" class="form-input"
                   placeholder="••••••••" required autocomplete="new-password" minlength="8">
            <button type="button" class="toggle-password" onclick="togglePassword('password')">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
        </div>

        <label class="checkbox-label">
          <input type="checkbox" name="newsletter" value="1" checked>
          Je souhaite recevoir les offres et nouveautés par email
        </label>

        <button type="submit" class="btn btn-primary btn-full">
          Créer mon compte gratuitement
        </button>

        <p style="font-size:.75rem;color:#8a7a5a;text-align:center;margin:0;">
          En créant un compte, vous acceptez nos <a href="/contact" class="link-gold">conditions d'utilisation</a>.
        </p>
      </form>

      <div class="auth-divider"><span>déjà inscrit ?</span></div>
      <p class="auth-alt">
        <a href="/connexion" class="link-gold" style="font-size:1rem;">Se connecter à mon compte</a>
      </p>
    </div>

    <div class="auth-visual" aria-hidden="true">
      <img src="/assets/img/brand/hero.png" alt="Itran Papier Peint" class="auth-visual-img">
      <div class="auth-visual-overlay">
        <div>
          <div class="auth-perks">
            <div class="auth-perk">✓ Suivi de commandes en temps réel</div>
            <div class="auth-perk">✓ Accès aux offres exclusives</div>
            <div class="auth-perk">✓ Liste de souhaits illimitée</div>
            <div class="auth-perk">✓ Tarifs professionnels disponibles</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
/* Inherits auth-section styles from login.php */
.auth-perks { display: flex; flex-direction: column; gap: 12px; }
.auth-perk { color: #fff; font-size: 1rem; display: flex; align-items: center; gap: 8px; }
.auth-perk::before { content: ''; }
</style>
<script>
function togglePassword(id) {
  const el = document.getElementById(id);
  el.type = el.type === 'password' ? 'text' : 'password';
}
</script>
