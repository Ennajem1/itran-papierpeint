<!-- CONTACT PAGE -->
<div class="page-hero contact-hero" style="position:relative; overflow:hidden; min-height:280px; display:flex; align-items:center;">
  <img src="/assets/img/ui/contact-bg.png" alt="Contactez ITRAN WALLS" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;">
  <div style="position:absolute;inset:0;background:linear-gradient(to right,rgba(26,26,46,0.85),rgba(26,26,46,0.4));z-index:1;"></div>
  <div class="container" style="position:relative;z-index:2;padding-top:var(--space-16);padding-bottom:var(--space-16);">
    <nav class="breadcrumb" style="color:rgba(255,255,255,0.7);margin-bottom:var(--space-4);">
      <a href="/" style="color:rgba(255,255,255,0.7);">Accueil</a> <span>›</span> <span>Contact</span>
    </nav>
    <h1 style="color:#fff;margin:0;">Contactez-nous</h1>
    <p style="color:rgba(255,255,255,0.8);margin-top:var(--space-3);">Notre équipe est disponible pour vous aider.</p>
  </div>
</div>

<div class="container section">
  <?php if ($success): ?>
  <div class="alert alert-success">✅ Votre message a été envoyé ! Nous vous répondrons dans les 24 heures.</div>
  <?php endif; ?>
  <?php if ($error): ?>
  <div class="alert alert-error">❌ Veuillez remplir tous les champs obligatoires.</div>
  <?php endif; ?>

  <div class="contact-layout">
    <!-- ── CONTACT FORM ────────────────────────────── -->
    <div class="contact-form-wrap">
      <h2>Envoyez-nous un message</h2>
      <form method="POST" action="/contact/envoyer" class="contact-form">
        <div class="form-row-2">
          <div class="form-group">
            <label class="form-label" for="contact-name">Nom complet *</label>
            <input type="text" name="name" id="contact-name" class="form-input" required placeholder="Votre nom">
          </div>
          <div class="form-group">
            <label class="form-label" for="contact-phone">Téléphone</label>
            <input type="tel" name="phone" id="contact-phone" class="form-input" placeholder="+212 6XX XXX XXX">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label" for="contact-email">Email *</label>
          <input type="email" name="email" id="contact-email" class="form-input" required placeholder="votre@email.com">
        </div>
        <div class="form-group">
          <label class="form-label" for="contact-type">Type de demande</label>
          <select name="type" id="contact-type" class="form-select">
            <option value="contact">Question générale</option>
            <option value="b2b">Partenariat / Grossiste</option>
            <option value="pro">Architecte / Décorateur</option>
            <option value="sample_request">Demande d'échantillon</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label" for="contact-subject">Sujet</label>
          <input type="text" name="subject" id="contact-subject" class="form-input" placeholder="Objet de votre message">
        </div>
        <div class="form-group">
          <label class="form-label" for="contact-message">Message *</label>
          <textarea name="message" id="contact-message" class="form-input" rows="5" required placeholder="Décrivez votre demande en détail..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-lg">Envoyer le message</button>
      </form>
    </div>

    <!-- ── CONTACT INFO ────────────────────────────── -->
    <div class="contact-info-wrap">
      <div class="contact-info-card">
        <h2>Nos Coordonnées</h2>
        <div class="contact-info-items">
          <div class="contact-info-item">
            <span class="contact-info-icon">📍</span>
            <div>
              <strong>Adresse</strong>
              <p>Casablanca, Maroc</p>
            </div>
          </div>
          <div class="contact-info-item">
            <span class="contact-info-icon">📞</span>
            <div>
              <strong>Téléphone</strong>
              <p><a href="tel:+212XXXXXXXXX">+212 XXX XXX XXX</a></p>
            </div>
          </div>
          <div class="contact-info-item">
            <span class="contact-info-icon">📧</span>
            <div>
              <strong>Email</strong>
              <p><a href="mailto:contact@itranwalls.com">contact@itranwalls.com</a></p>
            </div>
          </div>
          <div class="contact-info-item">
            <span class="contact-info-icon">⏰</span>
            <div>
              <strong>Horaires</strong>
              <p>Lun – Sam : 9h à 18h</p>
            </div>
          </div>
        </div>

        <div class="whatsapp-cta-card">
          <p>💬 Réponse rapide via WhatsApp</p>
          <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $_ENV['WHATSAPP_NUMBER'] ?? '212XXXXXXXXX') ?>" class="btn btn-whatsapp w-full" target="_blank">Ouvrir WhatsApp</a>
        </div>

        <div class="contact-social">
          <p>Suivez-nous :</p>
          <div class="social-links">
            <a href="#" class="social-link">Instagram</a>
            <a href="#" class="social-link">Facebook</a>
            <a href="#" class="social-link">TikTok</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
