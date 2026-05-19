<!-- src/Views/pages/account/_sidebar.php — Account Navigation Sidebar -->
<aside class="account-sidebar">
  <div class="sidebar-user">
    <div class="sidebar-avatar">
      <?= strtoupper(substr($customer['first_name'] ?? 'U', 0, 1)) ?>
    </div>
    <div class="sidebar-user-info">
      <strong><?= htmlspecialchars(($customer['first_name'] ?? '') . ' ' . ($customer['last_name'] ?? '')) ?></strong>
      <span><?= htmlspecialchars($customer['email'] ?? '') ?></span>
    </div>
  </div>

  <nav class="sidebar-nav">
    <?php
    $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $navItems = [
      '/mon-compte'           => ['icon' => 'M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z', 'label' => 'Tableau de bord'],
      '/mon-compte/commandes' => ['icon' => 'M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z M3 6h18 M16 10a4 4 0 0 1-8 0', 'label' => 'Mes commandes'],
      '/mon-compte/favoris'   => ['icon' => 'M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z', 'label' => 'Mes favoris'],
      '/mon-compte/profil'    => ['icon' => 'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z', 'label' => 'Mon profil'],
    ];
    foreach ($navItems as $path => $item):
      $isActive = ($currentPath === $path);
    ?>
    <a href="<?= $path ?>" class="sidebar-nav-item <?= $isActive ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="sidebar-nav-icon">
        <path d="<?= $item['icon'] ?>"/>
      </svg>
      <?= $item['label'] ?>
    </a>
    <?php endforeach; ?>
  </nav>

  <div class="sidebar-footer">
    <a href="/deconnexion" class="sidebar-logout">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4 M16 17l5-5-5-5 M21 12H9"/></svg>
      Se déconnecter
    </a>
  </div>
</aside>

<style>
.sidebar-user { display: flex; align-items: center; gap: 12px; padding-bottom: 20px; border-bottom: 1px solid #e8d5b0; margin-bottom: 20px; }
.sidebar-avatar { width: 44px; height: 44px; border-radius: 50%; background: linear-gradient(135deg, #c9a96e, #a07840); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.1rem; flex-shrink: 0; }
.sidebar-user-info strong { display: block; font-size: .9rem; color: #1a1209; }
.sidebar-user-info span { display: block; font-size: .75rem; color: #6b5a3a; word-break: break-all; }
.sidebar-nav { display: flex; flex-direction: column; gap: 4px; }
.sidebar-nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; text-decoration: none; color: #4a3a2a; font-size: .875rem; font-weight: 500; transition: background .15s, color .15s; }
.sidebar-nav-item:hover { background: #fdf8f0; color: #c9a96e; }
.sidebar-nav-item.active { background: linear-gradient(135deg, #c9a96e, #a07840); color: #fff; }
.sidebar-nav-icon { width: 18px; height: 18px; flex-shrink: 0; }
.sidebar-footer { margin-top: 24px; padding-top: 20px; border-top: 1px solid #e8d5b0; }
.sidebar-logout { display: flex; align-items: center; gap: 8px; color: #dc2626; font-size: .85rem; text-decoration: none; padding: 8px 12px; border-radius: 8px; transition: background .15s; }
.sidebar-logout:hover { background: #fef2f2; }
</style>
