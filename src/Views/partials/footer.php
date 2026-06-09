<!-- ═══════════════════════════════════════════════════════════
     FOOTER PARTIAL — with Brand Logo
     ═══════════════════════════════════════════════════════════ -->
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      
      <!-- Brand Column -->
      <div class="footer-brand">
        <a href="/" class="logo-link" aria-label="ITRAN WALLS">
          <img src="/assets/img/brand/logo.png" alt="ITRAN WALLS" class="logo-img logo-img-footer">
        </a>
        <p>Votre mur, votre histoire. L'art du papier peint, livré partout au Maroc avec passion et expertise.</p>
        <div class="footer-social">
          <a href="#" class="social-icon" aria-label="Instagram">📷</a>
          <a href="#" class="social-icon" aria-label="Facebook">📘</a>
          <a href="#" class="social-icon" aria-label="Pinterest">📌</a>
          <a href="#" class="social-icon" aria-label="TikTok">🎵</a>
        </div>
        <p class="footer-parent-brand">Une marque <strong>Itran Décor</strong> | ITRAN WALLS</p>
      </div>

      <!-- Navigation -->
      <div class="footer-col">
        <h4>Collections</h4>
        <a href="/categorie/salon" class="footer-link">Salon</a>
        <a href="/categorie/chambre" class="footer-link">Chambre</a>
        <a href="/categorie/enfants" class="footer-link">Chambre Enfant</a>
        <a href="/categorie/bureau" class="footer-link">Bureau</a>
        <a href="/categorie/cuisine" class="footer-link">Cuisine</a>
        <a href="/blog" class="footer-link">Blog Déco</a>
        <a href="/calculateur" class="footer-link">Estimateur de Projet</a>
      </div>

      <!-- Help & Service -->
      <div class="footer-col">
        <h4>Aide & Service</h4>
        <a href="/contact" class="footer-link">Nous Contacter</a>
        <a href="#" class="footer-link">FAQ</a>
        <a href="#" class="footer-link">Livraison & Retours</a>
        <a href="/professionnels" class="footer-link">Espace Professionnels</a>
        <a href="#" class="footer-link">Guide de Pose</a>
        <a href="/notre-histoire" class="footer-link">Notre Histoire</a>
      </div>

      <!-- Contact Info -->
      <div class="footer-col">
        <h4>Contact</h4>
        <div class="footer-contact-item">
          <span class="footer-contact-icon">📞</span>
          <div>
            <a href="tel:+212XXXXXXXXX" style="color:inherit;">+212-XXX-XXXXXX</a>
          </div>
        </div>
        <div class="footer-contact-item">
          <span class="footer-contact-icon">💬</span>
          <div>
            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $_ENV['WHATSAPP_NUMBER'] ?? '212XXXXXXXXX') ?>" target="_blank" style="color:var(--color-accent);">WhatsApp</a>
          </div>
        </div>
        <div class="footer-contact-item">
          <span class="footer-contact-icon">✉️</span>
          <div>contact@itranwalls.com</div>
        </div>
        <div class="footer-contact-item">
          <span class="footer-contact-icon">📍</span>
          <div>Casablanca, Maroc</div>
        </div>
        <div class="footer-contact-item">
          <span class="footer-contact-icon">🕐</span>
          <div>Lun-Sam: 9h-19h</div>
        </div>
      </div>

    </div>
  </div>

  <!-- Footer Bottom -->
  <div class="container">
    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> ITRAN WALLS. Tous droits réservés.</span>
      <div class="footer-bottom-links">
        <a href="#">Politique de confidentialité</a>
        <a href="#">CGV</a>
        <a href="/sitemap.xml">Sitemap</a>
      </div>
    </div>
  </div>
</footer>

<!-- WhatsApp Floating Button -->
<div class="whatsapp-float" id="whatsapp-float">
  <span class="whatsapp-float-text">Besoin d'aide ?</span>
  <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $_ENV['WHATSAPP_NUMBER'] ?? '212XXXXXXXXX') ?>?text=Bonjour%20ITRAN%20WALLS%20!"
     target="_blank" 
     class="whatsapp-float-btn"
     aria-label="Contactez ITRAN WALLS sur WhatsApp">
    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
      <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
    </svg>
  </a>
</div>
