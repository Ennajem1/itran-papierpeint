<!-- PROFESSIONALS PAGE -->
<div class="page-hero" style="position:relative;overflow:hidden;min-height:360px;display:flex;align-items:center;">
  <img src="/assets/img/ui/professionals-hero.png" alt="Espace Professionnels Itran" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;">
  <div style="position:absolute;inset:0;background:linear-gradient(to right,rgba(26,26,46,0.9),rgba(26,26,46,0.5));z-index:1;"></div>
  <div class="container" style="position:relative;z-index:2;padding-top:var(--space-20);padding-bottom:var(--space-20);">
    <span class="hero-label">Programme Exclusif</span>
    <h1 style="color:#fff;">Espace Professionnels</h1>
    <p style="color:rgba(255,255,255,0.8);max-width:560px;margin-top:var(--space-4);">Architectes, décorateurs d'intérieur, hôteliers et promoteurs immobiliers — bénéficiez de conditions commerciales exceptionnelles.</p>
    <a href="/contact?type=pro" class="btn btn-primary btn-lg" style="margin-top:var(--space-6);">Rejoindre le Programme Pro</a>
  </div>
</div>

<div class="container section">
  <div class="section-header">
    <h2>Pourquoi choisir Itran pour vos projets ?</h2>
    <p class="section-subtitle">Des avantages conçus spécialement pour les professionnels</p>
  </div>
  <div class="grid grid-cols-3" style="gap:var(--space-6);">
    <?php $benefits = [
      ['icon'=>'💰','title'=>'Tarifs B2B Exclusifs','desc'=>'Remises de 15 à 30% sur toute notre gamme selon votre volume d\'achat.'],
      ['icon'=>'🎨','title'=>'Échantillons Gratuits','desc'=>'Recevez des échantillons gratuits pour vos présentations clients.'],
      ['icon'=>'📦','title'=>'Commandes sur Mesure','desc'=>'Nous gérons vos grandes commandes avec livraison prioritaire.'],
      ['icon'=>'🤝','title'=>'Compte Dédié','desc'=>'Un commercial dédié pour vous accompagner dans tous vos projets.'],
      ['icon'=>'📐','title'=>'Assistance Technique','desc'=>'Conseils sur la pose, les produits adaptés à chaque surface.'],
      ['icon'=>'🏆','title'=>'Programme Partenaire','desc'=>'Rejoignez notre réseau et bénéficiez d\'une visibilité accrue.'],
    ]; ?>
    <?php foreach ($benefits as $b): ?>
    <div class="feature-card">
      <div class="feature-icon"><?= $b['icon'] ?></div>
      <h3><?= htmlspecialchars($b['title']) ?></h3>
      <p><?= htmlspecialchars($b['desc']) ?></p>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="pro-cta-section">
    <div class="estimator-card" style="max-width:700px;margin:var(--space-16) auto 0;">
      <h2 style="color:#fff;">Prêt à collaborer ?</h2>
      <p style="color:rgba(255,255,255,0.75);">Remplissez notre formulaire pro ou contactez-nous directement sur WhatsApp. Nous vous répondons sous 2h.</p>
      <div style="display:flex;gap:var(--space-4);justify-content:center;flex-wrap:wrap;margin-top:var(--space-6);">
        <a href="/contact" class="btn btn-primary btn-lg">Formulaire Pro</a>
        <a href="https://wa.me/212XXXXXXXXX?text=Bonjour, je suis un professionnel et je souhaite en savoir plus sur votre programme" class="btn btn-whatsapp btn-lg" target="_blank">WhatsApp Pro</a>
      </div>
    </div>
  </div>
</div>
