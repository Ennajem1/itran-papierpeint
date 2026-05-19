<?php
return [
    // ─── FR Public Routes ─────────────────────────────────────────────────────
    'GET /'                                  => ['HomeController', 'index'],
    'GET /categorie/{slug}'                  => ['CategoryController', 'show'],
    'GET /produit/{slug}'                    => ['ProductController', 'show'],
    'GET /recherche'                         => ['SearchController', 'index'],
    'GET /panier'                            => ['CartController', 'index'],
    'POST /panier/ajouter'                   => ['CartController', 'add'],
    'POST /panier/modifier'                  => ['CartController', 'update'],
    'POST /panier/supprimer'                 => ['CartController', 'remove'],
    'GET /commande'                          => ['CheckoutController', 'index'],
    'POST /commande/traiter'                 => ['CheckoutController', 'process'],
    'GET /commande/confirmation/{token}'     => ['OrderController', 'confirmation'],
    'GET /blog'                              => ['BlogController', 'index'],
    'GET /blog/{slug}'                       => ['BlogController', 'show'],
    'GET /calculateur'                       => ['HomeController', 'calculator'],
    'GET /professionnels'                    => ['HomeController', 'professionals'],
    'GET /notre-histoire'                    => ['HomeController', 'about'],
    'GET /contact'                           => ['InquiryController', 'contact'],
    'POST /contact/envoyer'                  => ['InquiryController', 'send'],

    // ─── AR Routes ────────────────────────────────────────────────────────────
    'GET /ar/'                               => ['HomeController', 'index'],
    'GET /ar/فئة/{slug}'                    => ['CategoryController', 'show'],
    'GET /ar/منتج/{slug}'                   => ['ProductController', 'show'],
    
    // ─── EN Routes ────────────────────────────────────────────────────────────
    'GET /en/'                               => ['HomeController', 'index'],
    'GET /en/category/{slug}'               => ['CategoryController', 'show'],
    'GET /en/product/{slug}'                => ['ProductController', 'show'],

    // ─── Customer Auth ────────────────────────────────────────────────────────
    'GET /connexion'                         => ['CustomerController', 'loginPage'],
    'POST /connexion/traiter'                => ['CustomerController', 'login'],
    'GET /inscription'                       => ['CustomerController', 'registerPage'],
    'POST /inscription/traiter'              => ['CustomerController', 'register'],
    'GET /deconnexion'                       => ['CustomerController', 'logout'],

    // ─── Customer Account ─────────────────────────────────────────────────────
    'GET /mon-compte'                        => ['CustomerController', 'dashboard'],
    'GET /mon-compte/profil'                 => ['CustomerController', 'profilePage'],
    'POST /mon-compte/profil/sauvegarder'    => ['CustomerController', 'profileSave'],
    'GET /mon-compte/commande/{orderNumber}' => ['CustomerController', 'orderDetail'],
    'GET /mon-compte/favoris'                => ['CustomerController', 'wishlist'],

    // ─── API Routes ───────────────────────────────────────────────────────────
    'POST /api/cart/add'                     => ['ApiController', 'cartAdd'],
    'POST /api/cart/update'                  => ['ApiController', 'cartUpdate'],
    'GET /api/search'                        => ['ApiController', 'search'],
    'POST /api/newsletter/subscribe'         => ['ApiController', 'newsletterSubscribe'],
    'POST /api/reviews/submit'               => ['ApiController', 'reviewSubmit'],
    'POST /api/estimator/calculate'          => ['ApiController', 'estimatorCalculate'],
    'GET /api/products/filter'               => ['ApiController', 'productsFilter'],
    'POST /api/wishlist/toggle'              => ['ApiController', 'wishlistToggle'],
    'POST /api/inquiry/submit'               => ['ApiController', 'inquirySubmit'],
    'GET /api/sitemap/generate'              => ['ApiController', 'generateSitemap'],

    // ─── Admin Auth ───────────────────────────────────────────────────────────
    'GET /admin/connexion'                   => ['Admin\\AuthController', 'loginPage'],
    'POST /admin/connexion/traiter'          => ['Admin\\AuthController', 'login'],
    'GET /admin/deconnexion'                 => ['Admin\\AuthController', 'logout'],

    // ─── Admin Dashboard ──────────────────────────────────────────────────────
    'GET /admin/'                            => ['Admin\\DashboardController', 'index'],

    // ─── Admin Products ───────────────────────────────────────────────────────
    'GET /admin/produits'                    => ['Admin\\ProductsController', 'index'],
    'GET /admin/produits/nouveau'            => ['Admin\\ProductsController', 'create'],
    'GET /admin/produits/{id}/modifier'      => ['Admin\\ProductsController', 'edit'],
    'POST /admin/produits/sauvegarder'       => ['Admin\\ProductsController', 'save'],
    'POST /admin/produits/toggle'            => ['Admin\\ProductsController', 'toggle'],
    'POST /admin/produits/supprimer'         => ['Admin\\ProductsController', 'delete'],

    // ─── Admin Orders ─────────────────────────────────────────────────────────
    'GET /admin/commandes'                   => ['Admin\\OrdersController', 'index'],
    'GET /admin/commandes/{orderNumber}'     => ['Admin\\OrdersController', 'show'],
    'POST /admin/commandes/statut'           => ['Admin\\OrdersController', 'updateStatus'],

    // ─── Admin Blog ───────────────────────────────────────────────────────────
    'GET /admin/blog'                        => ['Admin\\BlogAdminController', 'index'],
    'GET /admin/blog/nouveau'                => ['Admin\\BlogAdminController', 'create'],
    'GET /admin/blog/{id}/modifier'          => ['Admin\\BlogAdminController', 'edit'],
    'POST /admin/blog/sauvegarder'           => ['Admin\\BlogAdminController', 'save'],
    'POST /admin/blog/supprimer'             => ['Admin\\BlogAdminController', 'delete'],

    // ─── Admin Inquiries ──────────────────────────────────────────────────────
    'GET /admin/messages'                    => ['Admin\\InquiriesController', 'index'],
    'POST /admin/messages/lire'              => ['Admin\\InquiriesController', 'markRead'],
    'POST /admin/messages/repondre'          => ['Admin\\InquiriesController', 'reply'],
];
