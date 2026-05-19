<!-- ═══════════════════════════════════════════════════════════
     HEADER PARTIAL — Sticky Navigation with Brand Logo
     ═══════════════════════════════════════════════════════════ -->
<?php
global $session;
if (!isset($session)) { $session = new Session(); $session->start(); }
$cartModel  = new CartModel($session);
$cartCount  = $cartModel->count();
$isLoggedIn = $session->get('user_id') !== null;
$wishCount  = count($session->get('wishlist') ?? []);
$currentLang = Lang::current();
?>
<header class="site-header" id="site-header">
  <div class="container nav-container">
    
    <!-- Logo — Actual Brand Logo -->
    <a href="/" class="logo-link" aria-label="Itran Papier Peint - Accueil">
      <img src="/assets/img/brand/logo.png" alt="Itran Decor - Décoration Intérieur" class="logo-img">
    </a>

    <!-- Desktop Navigation -->
    <nav class="desktop-nav" aria-label="Navigation principale">
      <a href="/" class="nav-link">Accueil</a>
      <a href="/categorie/salon" class="nav-link">Collections</a>
      <a href="/categorie/nouveautes" class="nav-link">Nouveautés</a>
      <a href="/blog" class="nav-link">Blog</a>
      <a href="/calculateur" class="nav-link">Estimateur</a>
      <a href="/professionnels" class="nav-link">Professionnels</a>
    </nav>

    <!-- Header Actions -->
    <div class="header-actions">
      
      <!-- Search -->
      <button class="action-btn" id="search-toggle" aria-label="Rechercher">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="8"/>
          <path d="m21 21-4.3-4.3"/>
        </svg>
      </button>

      <!-- Language Switcher -->
      <div class="lang-switcher">
        <a href="?lang=fr" class="lang-btn <?= $currentLang === 'fr' ? 'active' : '' ?>">FR</a>
        <a href="?lang=ar" class="lang-btn <?= $currentLang === 'ar' ? 'active' : '' ?>">AR</a>
        <a href="?lang=en" class="lang-btn <?= $currentLang === 'en' ? 'active' : '' ?>">EN</a>
      </div>

      <!-- Account -->
      <?php if ($isLoggedIn): ?>
        <a href="/mon-compte" class="action-btn desktop-only" aria-label="Mon compte" title="Mon compte">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
            <circle cx="12" cy="7" r="4"/>
          </svg>
        </a>
      <?php else: ?>
        <a href="/connexion" class="action-btn desktop-only" aria-label="Connexion" title="Connexion">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
            <polyline points="10 17 15 12 10 7"/>
            <line x1="15" y1="12" x2="3" y2="12"/>
          </svg>
        </a>
      <?php endif; ?>

      <!-- Wishlist -->
      <a href="/mon-compte/favoris" class="action-btn desktop-only" aria-label="Liste de souhaits">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
        </svg>
        <?php if ($wishCount > 0): ?>
          <span class="action-badge"><?= $wishCount ?></span>
        <?php endif; ?>
      </a>

      <!-- Cart -->
      <a href="/panier" class="action-btn" aria-label="Panier">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/>
          <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
        </svg>
        <span class="action-badge" id="cart-count"><?= $cartCount ?></span>
      </a>

      <!-- Mobile Menu Button -->
      <button class="mobile-menu-btn" id="mobile-menu-btn" aria-label="Menu" aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </div>
</header>

<!-- Mobile Menu Overlay -->
<div class="mobile-menu" id="mobile-menu">
  <a href="/" class="nav-link">Accueil</a>
  <a href="/categorie/salon" class="nav-link">Collections</a>
  <a href="/categorie/nouveautes" class="nav-link">Nouveautés</a>
  <a href="/blog" class="nav-link">Blog</a>
  <a href="/calculateur" class="nav-link">Estimateur</a>
  <a href="/professionnels" class="nav-link">Professionnels</a>
  <a href="/contact" class="nav-link">Contact</a>
  <?php if ($isLoggedIn): ?>
    <a href="/mon-compte" class="nav-link">Mon Compte</a>
    <a href="/deconnexion" class="nav-link" style="color:#c9a96e;">Se déconnecter</a>
  <?php else: ?>
    <a href="/connexion" class="nav-link">Connexion</a>
    <a href="/inscription" class="nav-link" style="color:#c9a96e;">Créer un compte</a>
  <?php endif; ?>
  <div class="mobile-lang-switcher">
    <a href="?lang=fr" class="lang-btn <?= $currentLang === 'fr' ? 'active' : '' ?>">Français</a>
    <a href="?lang=ar" class="lang-btn <?= $currentLang === 'ar' ? 'active' : '' ?>">العربية</a>
    <a href="?lang=en" class="lang-btn <?= $currentLang === 'en' ? 'active' : '' ?>">English</a>
  </div>
</div>
