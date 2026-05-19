<!-- src/Views/pages/account/login.php -->
<section class="auth-section">
  <div class="auth-container">
    <div class="auth-card">
      <div class="auth-header">
        <img src="/assets/img/brand/logo.png" alt="Itran Papier Peint" class="auth-logo">
        <h1 class="auth-title">Connexion</h1>
        <p class="auth-subtitle">Accédez à votre espace personnel</p>
      </div>

      <?php if ($error === 'invalid'): ?>
        <div class="alert alert-error">Email ou mot de passe incorrect.</div>
      <?php elseif ($error === 'missing'): ?>
        <div class="alert alert-error">Veuillez remplir tous les champs.</div>
      <?php endif; ?>

      <form method="POST" action="/connexion/traiter" class="auth-form">
        <div class="form-group">
          <label for="email" class="form-label">Adresse email</label>
          <input type="email" id="email" name="email" class="form-input"
                 placeholder="votre@email.com" required autocomplete="email">
        </div>

        <div class="form-group">
          <label for="password" class="form-label">Mot de passe</label>
          <div class="input-with-toggle">
            <input type="password" id="password" name="password" class="form-input"
                   placeholder="Votre mot de passe" required autocomplete="current-password">
            <button type="button" class="toggle-password" onclick="togglePassword('password')">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-full" id="login-btn">
          Se connecter
        </button>
      </form>

      <div class="auth-divider"><span>ou</span></div>

      <p class="auth-alt">
        Pas encore de compte ?
        <a href="/inscription" class="link-gold">Créer un compte gratuit</a>
      </p>
      <p class="auth-alt" style="margin-top:8px;">
        <a href="/contact" class="link-muted">Besoin d'aide ? Contactez-nous</a>
      </p>
    </div>

    <!-- Side visual -->
    <div class="auth-visual" aria-hidden="true">
      <img src="/assets/img/brand/hero.png" alt="Itran Papier Peint" class="auth-visual-img">
      <div class="auth-visual-overlay">
        <blockquote class="auth-quote">
          "Votre mur, votre histoire."
          <cite>— Itran Decor</cite>
        </blockquote>
      </div>
    </div>
  </div>
</section>

<style>
.auth-section { min-height: calc(100vh - 80px); display: flex; align-items: center; background: var(--cream-bg, #fdf8f0); padding: 40px 20px; }
.auth-container { max-width: 960px; margin: 0 auto; width: 100%; display: grid; grid-template-columns: 1fr 1fr; gap: 0; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,.15); }
.auth-card { background: #fff; padding: 48px 40px; display: flex; flex-direction: column; justify-content: center; }
.auth-logo { height: 50px; margin-bottom: 24px; }
.auth-title { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--dark-bg, #1a1209); margin: 0 0 8px; }
.auth-subtitle { color: #6b5a3a; margin: 0 0 32px; font-size: .95rem; }
.auth-header { margin-bottom: 4px; }
.alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: .9rem; }
.alert-error { background: #fef2f2; color: #dc2626; border: 1px solid #fca5a5; }
.alert-success { background: #f0fdf4; color: #16a34a; border: 1px solid #86efac; }
.auth-form { display: flex; flex-direction: column; gap: 20px; }
.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-label { font-size: .875rem; font-weight: 600; color: #1a1209; }
.form-input { padding: 12px 16px; border: 1.5px solid #e8d5b0; border-radius: 8px; font-size: 1rem; font-family: inherit; transition: border-color .2s, box-shadow .2s; background: #fff; }
.form-input:focus { outline: none; border-color: #c9a96e; box-shadow: 0 0 0 3px rgba(201,169,110,.15); }
.input-with-toggle { position: relative; }
.input-with-toggle .form-input { padding-right: 44px; width: 100%; box-sizing: border-box; }
.toggle-password { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #8a7a5a; padding: 4px; }
.btn-full { width: 100%; justify-content: center; padding: 14px; font-size: 1rem; margin-top: 4px; }
.auth-divider { text-align: center; margin: 24px 0; position: relative; color: #c4b49a; font-size: .85rem; }
.auth-divider::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: #e8d5b0; }
.auth-divider span { position: relative; background: #fff; padding: 0 12px; }
.auth-alt { text-align: center; color: #6b5a3a; font-size: .9rem; margin: 8px 0 0; }
.link-gold { color: #c9a96e; font-weight: 600; text-decoration: none; }
.link-gold:hover { text-decoration: underline; }
.link-muted { color: #8a7a5a; font-size: .85rem; text-decoration: none; }
.link-muted:hover { color: #c9a96e; }
.auth-visual { position: relative; overflow: hidden; }
.auth-visual-img { width: 100%; height: 100%; object-fit: cover; }
.auth-visual-overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(26,18,9,.8) 0%, rgba(26,18,9,.2) 100%); display: flex; align-items: flex-end; padding: 40px; }
.auth-quote { color: #fff; font-family: 'Playfair Display', serif; font-size: 1.4rem; margin: 0; font-style: italic; }
.auth-quote cite { display: block; font-size: .85rem; font-family: Inter, sans-serif; color: #c9a96e; font-style: normal; margin-top: 8px; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.checkbox-label { display: flex; align-items: center; gap: 10px; font-size: .875rem; color: #6b5a3a; cursor: pointer; }
.checkbox-label input[type=checkbox] { accent-color: #c9a96e; width: 16px; height: 16px; }
@media (max-width: 700px) {
  .auth-container { grid-template-columns: 1fr; }
  .auth-visual { display: none; }
  .auth-card { padding: 32px 24px; }
  .form-row { grid-template-columns: 1fr; }
}
</style>
<script>
function togglePassword(id) {
  const el = document.getElementById(id);
  el.type = el.type === 'password' ? 'text' : 'password';
}
</script>
