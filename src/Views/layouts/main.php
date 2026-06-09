<!DOCTYPE html>
<html lang="<?= Lang::current() ?>" dir="<?= Lang::current() === 'ar' ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'ITRAN WALLS | Papier Peint Maroc') ?></title>
    <meta name="description" content="<?= htmlspecialchars($meta_description ?? 'ITRAN WALLS — Spécialiste N°1 du papier peint au Maroc. Livraison partout au Maroc.') ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= htmlspecialchars(($_ENV['APP_URL'] ?? 'https://itranwalls.com') . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($title ?? 'ITRAN WALLS | Papier Peint Maroc') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($meta_description ?? 'ITRAN WALLS — Spécialiste N°1 du papier peint au Maroc.') ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= htmlspecialchars(($_ENV['APP_URL'] ?? 'https://itranwalls.com') . ($_SERVER['REQUEST_URI'] ?? '/')) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($_ENV['APP_URL'] ?? 'https://itranwalls.com') ?>/assets/img/brand/hero.png">
    <meta property="og:site_name" content="ITRAN WALLS">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($title ?? 'ITRAN WALLS') ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($meta_description ?? 'ITRAN WALLS — Spécialiste N°1 du papier peint au Maroc.') ?>">
    
    <!-- Favicon — Brand Logo -->
    <link rel="icon" type="image/png" href="/assets/img/brand/logo.png">
    <link rel="apple-touch-icon" href="/assets/img/brand/logo.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@300;400;500;600;700&family=Tajawal:wght@300;400;500;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@300;400;500;600;700&family=Tajawal:wght@300;400;500;700&display=swap">

    <!-- CSS Design System (load order matters) -->
    <link rel="stylesheet" href="/assets/css/design-system.css">
    <link rel="stylesheet" href="/assets/css/base.css">
    <link rel="stylesheet" href="/assets/css/layout.css">
    <link rel="stylesheet" href="/assets/css/components.css">
    <link rel="stylesheet" href="/assets/css/navigation.css">
    <?php if(Lang::current() === 'ar'): ?>
    <link rel="stylesheet" href="/assets/css/rtl.css">
    <?php endif; ?>
    
    <?= $extra_css ?? '' ?>
</head>
<body>
    <?php require BASE_PATH . '/src/Views/partials/header.php'; ?>

    <main id="main-content">
        <?= $content ?? '' ?>
    </main>

    <?php require BASE_PATH . '/src/Views/partials/footer.php'; ?>

    <script src="/assets/js/app.js" defer></script>
    <script src="/assets/js/navigation.js" defer></script>
    <?= $extra_js ?? '' ?>
</body>
</html>
