<!-- src/Views/pages/admin/login.php -->
<div class="login-card">
  <div class="login-logo">
    <img src="/assets/img/brand/logo.png" alt="Itran Papier Peint">
    <h1>Espace Admin</h1>
    <p>Itran Papier Peint</p>
  </div>

  <?php if (($error ?? null) === 'invalid'): ?>
    <div class="alert">Identifiants incorrects. Veuillez réessayer.</div>
  <?php endif; ?>

  <form method="POST" action="/admin/connexion/traiter">
    <div class="form-group">
      <label class="form-label">Nom d'utilisateur</label>
      <input type="text" name="username" class="form-input" placeholder="admin" required autocomplete="username">
    </div>
    <div class="form-group">
      <label class="form-label">Mot de passe</label>
      <input type="password" name="password" class="form-input" placeholder="••••••••" required autocomplete="current-password">
    </div>
    <button type="submit" class="btn-submit">Se connecter</button>
  </form>

  <a href="/" class="back-link">← Retour au site</a>
</div>
