<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title ?? 'Admin | Itran Papier Peint') ?></title>
  <link rel="icon" type="image/png" href="/assets/img/brand/logo.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600&display=swap">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --gold: #c9a96e; --dark: #1a1209; --sidebar-w: 240px;
      --sidebar-bg: #0f0a04; --text: #1a1209; --muted: #6b5a3a;
      --border: #e8d5b0; --bg: #fdf8f0; --white: #fff;
      --success: #16a34a; --danger: #dc2626; --info: #0369a1;
    }
    body { font-family: Inter, sans-serif; background: var(--bg); color: var(--text); display: flex; min-height: 100vh; }

    /* Sidebar */
    .admin-sidebar { width: var(--sidebar-w); background: var(--sidebar-bg); position: fixed; top: 0; left: 0; height: 100vh; display: flex; flex-direction: column; z-index: 100; overflow-y: auto; }
    .admin-logo { padding: 24px 20px; border-bottom: 1px solid rgba(201,169,110,.2); }
    .admin-logo img { height: 36px; filter: brightness(0) invert(1); opacity: .9; }
    .admin-logo span { display: block; color: var(--gold); font-size: .7rem; letter-spacing: 2px; text-transform: uppercase; margin-top: 4px; }
    .admin-nav { padding: 16px 12px; flex: 1; display: flex; flex-direction: column; gap: 2px; }
    .admin-nav-section { color: rgba(201,169,110,.5); font-size: .65rem; letter-spacing: 1.5px; text-transform: uppercase; padding: 12px 8px 6px; }
    .admin-nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; text-decoration: none; color: rgba(255,255,255,.6); font-size: .85rem; font-weight: 500; transition: all .15s; }
    .admin-nav-item:hover { background: rgba(255,255,255,.07); color: #fff; }
    .admin-nav-item.active { background: rgba(201,169,110,.15); color: var(--gold); border: 1px solid rgba(201,169,110,.2); }
    .admin-nav-item svg { width: 18px; height: 18px; flex-shrink: 0; }
    .admin-nav-badge { margin-left: auto; background: var(--danger); color: #fff; font-size: .65rem; padding: 2px 7px; border-radius: 999px; font-weight: 700; }
    .admin-nav-footer { padding: 16px 12px; border-top: 1px solid rgba(255,255,255,.08); }
    .admin-logout-btn { display: flex; align-items: center; gap: 8px; color: rgba(255,255,255,.4); font-size: .8rem; text-decoration: none; padding: 8px 12px; border-radius: 6px; transition: all .15s; }
    .admin-logout-btn:hover { color: var(--danger); background: rgba(220,38,38,.1); }

    /* Main */
    .admin-main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; }
    .admin-topbar { background: var(--white); border-bottom: 1px solid var(--border); padding: 0 32px; height: 64px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 50; }
    .topbar-title { font-family: 'Playfair Display', serif; font-size: 1.3rem; color: var(--dark); }
    .topbar-right { display: flex; align-items: center; gap: 16px; }
    .topbar-admin { font-size: .85rem; color: var(--muted); }
    .topbar-admin strong { color: var(--dark); }
    .admin-content { padding: 32px; flex: 1; }

    /* Alerts */
    .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: .9rem; }
    .alert-success { background: #f0fdf4; color: var(--success); border: 1px solid #86efac; }
    .alert-error { background: #fef2f2; color: var(--danger); border: 1px solid #fca5a5; }

    /* Cards */
    .admin-card { background: var(--white); border-radius: 12px; box-shadow: 0 1px 8px rgba(0,0,0,.06); }
    .admin-card-header { padding: 20px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; gap: 16px; }
    .admin-card-title { font-family: 'Playfair Display', serif; font-size: 1.1rem; color: var(--dark); }
    .admin-card-body { padding: 24px; }

    /* Tables */
    .admin-table-wrap { overflow-x: auto; }
    .admin-table { width: 100%; border-collapse: collapse; font-size: .875rem; }
    .admin-table th { padding: 10px 14px; background: var(--bg); color: var(--muted); font-weight: 600; text-align: left; border-bottom: 2px solid var(--border); white-space: nowrap; }
    .admin-table td { padding: 12px 14px; border-bottom: 1px solid #f5ede0; color: var(--text); vertical-align: middle; }
    .admin-table tr:hover td { background: #faf5ec; }

    /* Buttons */
    .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 8px; font-size: .875rem; font-weight: 600; text-decoration: none; border: none; cursor: pointer; transition: all .15s; font-family: Inter, sans-serif; }
    .btn-gold { background: var(--gold); color: var(--dark); }
    .btn-gold:hover { background: #b8934a; transform: translateY(-1px); }
    .btn-outline { background: transparent; border: 1.5px solid var(--border); color: var(--text); }
    .btn-outline:hover { border-color: var(--gold); color: var(--gold); }
    .btn-danger { background: #fef2f2; color: var(--danger); border: 1px solid #fca5a5; }
    .btn-danger:hover { background: var(--danger); color: #fff; }
    .btn-sm { padding: 5px 12px; font-size: .8rem; }
    .btn-xs { padding: 3px 8px; font-size: .75rem; }

    /* Status badges */
    .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; }
    .badge-pending { background: #fef3c7; color: #92400e; }
    .badge-confirmed, .badge-processing { background: #dbeafe; color: #1d4ed8; }
    .badge-shipped { background: #e0f2fe; color: #0369a1; }
    .badge-delivered { background: #dcfce7; color: #15803d; }
    .badge-cancelled, .badge-refunded { background: #fef2f2; color: var(--danger); }
    .badge-new { background: #fef3c7; color: #92400e; }
    .badge-read, .badge-replied { background: #dcfce7; color: #15803d; }
    .badge-published { background: #dcfce7; color: #15803d; }
    .badge-draft { background: #f3f4f6; color: #6b7280; }
    .badge-active { background: #dcfce7; color: #15803d; }
    .badge-inactive { background: #f3f4f6; color: #6b7280; }

    /* Form elements */
    .form-group { display: flex; flex-direction: column; gap: 6px; }
    .form-label { font-size: .8rem; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; }
    .form-input, .form-select, .form-textarea { padding: 10px 14px; border: 1.5px solid var(--border); border-radius: 8px; font-size: .9rem; font-family: Inter, sans-serif; transition: border-color .2s; background: var(--white); width: 100%; }
    .form-input:focus, .form-select:focus, .form-textarea:focus { outline: none; border-color: var(--gold); box-shadow: 0 0 0 3px rgba(201,169,110,.15); }
    .form-textarea { min-height: 120px; resize: vertical; }
    .form-row { display: grid; gap: 20px; }
    .form-row-2 { grid-template-columns: 1fr 1fr; }
    .form-row-3 { grid-template-columns: 1fr 1fr 1fr; }
    .form-check { display: flex; align-items: center; gap: 8px; font-size: .9rem; color: var(--text); cursor: pointer; }
    .form-check input { accent-color: var(--gold); width: 16px; height: 16px; }

    /* Pagination */
    .pagination { display: flex; gap: 8px; align-items: center; margin-top: 20px; }
    .page-link { padding: 6px 12px; border-radius: 6px; border: 1.5px solid var(--border); color: var(--text); text-decoration: none; font-size: .85rem; transition: all .15s; }
    .page-link:hover { border-color: var(--gold); color: var(--gold); }
    .page-link.active { background: var(--gold); border-color: var(--gold); color: var(--dark); font-weight: 700; }

    /* Misc utilities */
    .text-gold { color: var(--gold); }
    .text-muted { color: var(--muted); }
    .text-danger { color: var(--danger); }
    .flex { display: flex; }
    .items-center { align-items: center; }
    .gap-2 { gap: 8px; }
    .gap-3 { gap: 12px; }
    .mb-4 { margin-bottom: 16px; }
    .mb-6 { margin-bottom: 24px; }
    .product-thumb { width: 44px; height: 44px; border-radius: 6px; object-fit: cover; }
    .search-bar { display: flex; gap: 8px; }
    .search-input { padding: 8px 14px; border: 1.5px solid var(--border); border-radius: 8px; font-size: .875rem; font-family: Inter, sans-serif; min-width: 220px; }
    .search-input:focus { outline: none; border-color: var(--gold); }
  </style>
</head>
<body>

<!-- ═══════════════════════ SIDEBAR ═══════════════════════ -->
<aside class="admin-sidebar">
  <div class="admin-logo">
    <img src="/assets/img/brand/logo.png" alt="Itran Papier Peint">
    <span>Administration</span>
  </div>

  <nav class="admin-nav">
    <span class="admin-nav-section">Général</span>
    <a href="/admin/" class="admin-nav-item <?= str_ends_with($_SERVER['REQUEST_URI'], '/admin/') ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
      Tableau de bord
    </a>

    <span class="admin-nav-section">Boutique</span>
    <a href="/admin/produits" class="admin-nav-item <?= str_contains($_SERVER['REQUEST_URI'], '/admin/produits') ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>
      Produits
    </a>
    <a href="/admin/commandes" class="admin-nav-item <?= str_contains($_SERVER['REQUEST_URI'], '/admin/commandes') ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
      Commandes
    </a>

    <span class="admin-nav-section">Contenu</span>
    <a href="/admin/blog" class="admin-nav-item <?= str_contains($_SERVER['REQUEST_URI'], '/admin/blog') ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
      Articles Blog
    </a>
    <a href="/admin/messages" class="admin-nav-item <?= str_contains($_SERVER['REQUEST_URI'], '/admin/messages') ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
      Messages
    </a>

    <span class="admin-nav-section">Site</span>
    <a href="/" target="_blank" class="admin-nav-item">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
      Voir le site
    </a>
  </nav>

  <div class="admin-nav-footer">
    <a href="/admin/deconnexion" class="admin-logout-btn">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      Déconnexion (<?= htmlspecialchars($_SESSION['admin_user'] ?? 'admin') ?>)
    </a>
  </div>
</aside>

<!-- ═══════════════════════ MAIN ═══════════════════════ -->
<main class="admin-main">
  <header class="admin-topbar">
    <h1 class="topbar-title"><?= htmlspecialchars(preg_replace('/\s?\|.*$/', '', $title ?? 'Admin')) ?></h1>
    <div class="topbar-right">
      <span class="topbar-admin">Connecté en tant que <strong><?= htmlspecialchars($_SESSION['admin_user'] ?? 'admin') ?></strong></span>
      <a href="/" target="_blank" class="btn btn-outline btn-sm">Voir le site ↗</a>
    </div>
  </header>

  <div class="admin-content">
    <?php if (isset($_GET['saved'])): ?><div class="alert alert-success">✅ Sauvegardé avec succès.</div><?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">🗑️ Supprimé avec succès.</div><?php endif; ?>
    <?php if (isset($_GET['error'])): ?><div class="alert alert-error">❌ Erreur : <?= htmlspecialchars($_GET['error']) ?></div><?php endif; ?>
    <?= $content ?? '' ?>
  </div>
</main>

</body>
</html>
