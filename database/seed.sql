-- ============================================================
-- ItranPapierPeint — Database Seed
-- Run AFTER schema.sql
-- ============================================================

-- product_categories junction table (missing from schema)
CREATE TABLE IF NOT EXISTS product_categories (
  product_id  INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (product_id, category_id),
  FOREIGN KEY (product_id)  REFERENCES products(id)   ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── CATEGORIES ───────────────────────────────────────────────────────────────
INSERT INTO categories (slug_fr, slug_ar, slug_en, name_fr, name_ar, name_en, desc_fr, image, icon, sort_order, is_active) VALUES
('salon',        'صالون',    'living-room', 'Salon',          'الصالون',     'Living Room',  'Papiers peints élégants pour votre salon. Du moderne au classique.', 'salon.png',   'sofa',    1, 1),
('chambre',      'غرفة-نوم', 'bedroom',     'Chambre',        'غرفة النوم',  'Bedroom',      'Créez une atmosphère apaisante dans votre chambre.', 'chambre.png', 'bed',     2, 1),
('enfants',      'اطفال',    'kids',        'Chambre Enfants', 'غرفة الأطفال','Kids Room',   'Des couleurs joyeuses et des motifs ludiques pour les enfants.', 'enfants.png', 'star',    3, 1),
('bureau',       'مكتب',     'office',      'Bureau',          'المكتب',      'Office',       'Des papiers peints professionnels pour votre espace de travail.', NULL, 'briefcase', 4, 1),
('salle-de-bain','حمام',     'bathroom',    'Salle de bain',   'الحمام',      'Bathroom',     'Papiers peints résistants à l\'humidité pour votre salle de bain.', NULL, 'droplets', 5, 1),
('nouveautes',   'جديد',     'new-arrivals','Nouveautés',      'الجديد',      'New Arrivals', 'Les dernières collections Itran Papier Peint.', NULL, 'sparkles', 6, 1),
('soldes',       'تخفيضات',  'sale',        'Soldes',          'التخفيضات',   'Sale',         'Nos meilleures offres et promotions.', NULL, 'tag', 7, 1);

-- ─── PRODUCTS ─────────────────────────────────────────────────────────────────
INSERT INTO products (
  sku, slug_fr, slug_ar, slug_en,
  name_fr, name_ar, name_en,
  short_desc_fr, short_desc_ar, short_desc_en,
  desc_fr,
  price, price_promo, price_b2b,
  stock_qty, roll_width_cm, roll_length_m, pattern_repeat_cm,
  material, finish, country_origin, brand,
  is_sample_available, sample_price,
  is_featured, is_new, is_active,
  avg_rating, review_count, sort_order,
  meta_title_fr, meta_desc_fr
) VALUES
-- 1. Floral Gold
('IPP-001', 'papier-peint-floral-dore', 'ورق-جدار-زهري-ذهبي', 'golden-floral-wallpaper',
 'Papier Peint Floral Doré', 'ورق جدار زهري ذهبي', 'Golden Floral Wallpaper',
 'Élégance florale avec reflets dorés — idéal pour le salon.', 'أناقة زهرية مع لمسات ذهبية للصالون', 'Elegant floral with gold accents for the living room.',
 '<p>Ce papier peint exceptionnel marie les motifs floraux traditionnels avec une palette dorée sophistiquée. Fabriqué en intissé de haute qualité, il offre une pose facile et une durabilité remarquable.</p><ul><li>Matière : Intissé premium</li><li>Dimensions : 53cm × 10m par rouleau</li><li>Lessivable : Oui</li><li>Résistant à la lumière : Oui</li></ul>',
 299.00, 249.00, 220.00,
 45, 53.00, 10.00, 32.00,
 'Intissé', 'Satiné', 'Maroc', 'Itran Decor',
 1, 15.00, 1, 1, 1,
 4.80, 24, 1,
 'Papier Peint Floral Doré | Itran Papier Peint Maroc', 'Découvrez notre papier peint floral doré, élégant et facile à poser. Livraison partout au Maroc.'),

-- 2. Geometric Navy
('IPP-002', 'papier-peint-geometrique-marine', 'ورق-جدار-هندسي-كحلي', 'navy-geometric-wallpaper',
 'Papier Peint Géométrique Marine', 'ورق جدار هندسي كحلي', 'Navy Geometric Wallpaper',
 'Motifs géométriques modernes en bleu marine — style contemporain.', 'تصاميم هندسية حديثة باللون الكحلي', 'Modern geometric patterns in navy blue.',
 '<p>Ce papier peint géométrique contemporain apporte une touche de sophistication à tout espace. Les formes géométriques précises en bleu marine créent un impact visuel fort tout en restant élégant.</p>',
 349.00, NULL, 280.00,
 38, 53.00, 10.00, 0,
 'Vinyle', 'Mat', 'Belgique', 'Artique',
 1, 15.00, 1, 0, 1,
 4.60, 18, 2,
 'Papier Peint Géométrique Marine | Itran Papier Peint', 'Papier peint géométrique bleu marine pour salon moderne. Large choix de collections au Maroc.'),

-- 3. Kids Jungle
('IPP-003', 'papier-peint-jungle-enfants', 'ورق-جدار-غابة-اطفال', 'kids-jungle-wallpaper',
 'Papier Peint Jungle Enfants', 'ورق جدار غابة الأطفال', 'Kids Jungle Wallpaper',
 'Aventure dans la jungle pour la chambre des enfants.', 'مغامرة في الغابة لغرفة الأطفال', 'Jungle adventure for the kids room.',
 '<p>Transportez vos enfants dans une jungle colorée et enchantée avec ce papier peint ludique. Les animaux et plantes tropicaux éveilleront l\'imagination de vos petits aventuriers.</p>',
 199.00, NULL, 160.00,
 62, 53.00, 10.00, 64.00,
 'Papier vinyle', 'Satiné', 'France', 'Jungle Kids',
 1, 15.00, 1, 1, 1,
 4.90, 31, 3,
 'Papier Peint Jungle Chambre Enfant | Itran', 'Papier peint jungle pour chambre enfant. Coloré, résistant et facile à nettoyer.'),

-- 4. Texture Linen
('IPP-004', 'papier-peint-texture-lin', 'ورق-جدار-ملمس-كتان', 'linen-texture-wallpaper',
 'Papier Peint Texture Lin', 'ورق جدار ملمس كتان', 'Linen Texture Wallpaper',
 'Texture naturelle du lin pour une ambiance chaleureuse.', 'ملمس طبيعي للكتان لأجواء دافئة', 'Natural linen texture for a warm ambiance.',
 '<p>Ce papier peint imite à la perfection la texture naturelle du lin. Sa finition subtile apporte chaleur et caractère à n\'importe quelle pièce, du salon à la chambre.</p>',
 249.00, NULL, 200.00,
 55, 53.00, 10.00, 0,
 'Intissé', 'Mat velouté', 'Allemagne', 'NaturWall',
 1, 15.00, 0, 0, 1,
 4.70, 12, 4,
 'Papier Peint Texture Lin | Itran Papier Peint Maroc', 'Papier peint texture lin naturel pour salon et chambre. Livraison rapide au Maroc.'),

-- 5. Marble White
('IPP-005', 'papier-peint-marbre-blanc', 'ورق-جدار-رخام-ابيض', 'white-marble-wallpaper',
 'Papier Peint Marbre Blanc', 'ورق جدار رخام أبيض', 'White Marble Wallpaper',
 'L\'élégance intemporelle du marbre blanc pour votre intérieur.', 'فخامة الرخام الأبيض لمنزلك', 'Timeless elegance of white marble for your interior.',
 '<p>Recréez la splendeur du marbre authentique sans les contraintes de prix et d\'installation. Ce papier peint haut de gamme offre un rendu visuel saisissant.</p>',
 389.00, 329.00, 300.00,
 28, 53.00, 10.00, 0,
 'Vinyle premium', 'Brillant', 'Italie', 'Lusso',
 1, 15.00, 1, 1, 1,
 4.85, 42, 5,
 'Papier Peint Marbre Blanc | Itran Papier Peint', 'Papier peint effet marbre blanc luxueux. Qualité premium disponible au Maroc.'),

-- 6. Boho Terracotta
('IPP-006', 'papier-peint-boho-terracotta', 'ورق-جدار-بوهو-ترا-كوتا', 'boho-terracotta-wallpaper',
 'Papier Peint Boho Terracotta', 'ورق جدار بوهو تيراكوتا', 'Boho Terracotta Wallpaper',
 'Style boho chic aux tons chaleureux de terracotta.', 'أسلوب بوهو شيك بألوان تيراكوتا الدافئة', 'Boho chic style in warm terracotta tones.',
 '<p>Inspiré des tendances décoratives contemporaines, ce papier peint mêle motifs organiques et palette terracotta pour créer une atmosphère chaleureuse et authentique.</p>',
 279.00, NULL, 225.00,
 41, 53.00, 10.00, 53.00,
 'Intissé', 'Satiné', 'Espagne', 'Baja Casa',
 1, 15.00, 0, 1, 1,
 4.65, 9, 6,
 'Papier Peint Boho Terracotta | Itran', 'Papier peint boho terracotta tendance. Style bohème chic livré partout au Maroc.');

-- ─── PRODUCT IMAGES ───────────────────────────────────────────────────────────
INSERT INTO product_images (product_id, filename, alt_fr, is_primary, sort_order) VALUES
(1, 'floral-gold.png',    'Papier peint floral doré salon', 1, 0),
(2, 'geometric-navy.png', 'Papier peint géométrique marine', 1, 0),
(3, 'kids-jungle.png',    'Papier peint jungle enfants', 1, 0),
(4, 'texture-linen.png',  'Papier peint texture lin naturel', 1, 0);

-- ─── PRODUCT-CATEGORY LINKS ───────────────────────────────────────────────────
INSERT INTO product_categories (product_id, category_id) VALUES
(1, 1), -- Floral Gold → Salon
(2, 1), -- Geometric Navy → Salon
(2, 6), -- Geometric Navy → Nouveautés
(3, 3), -- Kids Jungle → Enfants
(4, 1), -- Texture Linen → Salon
(4, 2), -- Texture Linen → Chambre
(5, 1), -- Marble White → Salon
(5, 6), -- Marble White → Nouveautés
(6, 1), -- Boho Terracotta → Salon
(6, 2); -- Boho Terracotta → Chambre

-- ─── BLOG POSTS ───────────────────────────────────────────────────────────────
INSERT INTO blog_posts (
  slug_fr, title_fr, content_fr, excerpt_fr,
  author, category, featured_image, reading_time,
  meta_title_fr, meta_desc_fr,
  is_published, published_at
) VALUES
('comment-choisir-papier-peint-salon',
 'Comment Choisir le Bon Papier Peint pour votre Salon ?',
 '<p>Choisir le papier peint parfait pour votre salon peut transformer radicalement l\'ambiance de votre intérieur. Voici nos conseils d\'experts pour faire le bon choix.</p>
  <h2>1. Évaluer la taille de votre pièce</h2>
  <p>Les motifs clairs et les couleurs pâles agrandissent visuellement les petites pièces, tandis que les motifs foncés peuvent créer une atmosphère intime dans les grands espaces.</p>
  <h2>2. Choisir le bon matériau</h2>
  <p>L\'intissé est le plus recommandé pour sa facilité de pose et sa résistance. Le vinyle convient aux pièces humides. Le papier classique est plus économique mais moins durable.</p>
  <h2>3. Calculer la quantité nécessaire</h2>
  <p>Utilisez notre estimateur gratuit pour calculer précisément le nombre de rouleaux nécessaires en tenant compte de vos ouvertures (portes et fenêtres) et des raccords de motifs.</p>
  <h2>Conclusion</h2>
  <p>N\'hésitez pas à commander des échantillons avant de vous décider. Chez Itran Papier Peint, nous proposons des échantillons à seulement 15 MAD pour vous aider à faire le meilleur choix.</p>',
 'Nos experts vous guident pour choisir le papier peint idéal pour votre salon — matière, motif, couleur, quantité.',
 'Équipe Itran', 'Conseils déco', 'comment-choisir-papier-peint-salon.png', 6,
 'Comment Choisir son Papier Peint Salon | Guide Complet 2025', 'Guide complet pour choisir le papier peint de votre salon au Maroc. Conseils matière, motifs, couleurs.',
 1, NOW()),

('tendances-papier-peint-2025',
 'Les Tendances Papier Peint à ne pas Manquer en 2025',
 '<p>2025 marque le retour en force des papiers peints dans la décoration intérieure marocaine. Découvrez les 5 grandes tendances de cette année.</p>
  <h2>1. La texture naturelle</h2>
  <p>Lin, jute, raphia — les matières naturelles envahissent nos intérieurs. Les papiers peints imitant ces textures apportent chaleur et authenticité.</p>
  <h2>2. Le terrazzo géométrique</h2>
  <p>Les motifs géométriques inspirés du terrazzo font un retour remarqué, avec des palettes pastel sophistiquées.</p>
  <h2>3. Le vert botanique</h2>
  <p>La nature s\'invite dans nos maisons avec des motifs floraux et botaniques dans toutes les teintes de vert.</p>
  <h2>4. Le Marocain revisité</h2>
  <p>Les motifs zellige et arabesques revisités avec des couleurs contemporaines — un bel hommage à notre patrimoine culturel.</p>
  <h2>5. L\'effet matière</h2>
  <p>Marbre, béton, bois — les papiers peints trompe-l\'œil permettent d\'obtenir des effets luxueux à moindre coût.</p>',
 'Découvrez les 5 grandes tendances papier peint 2025 qui transformeront votre intérieur.',
 'Équipe Itran', 'Tendances', 'tendances-papier-peint-2025.png', 5,
 'Tendances Papier Peint 2025 | Itran Papier Peint Maroc', 'Les meilleures tendances papier peint 2025 pour décorer votre maison au Maroc.',
 1, NOW()),

('guide-pose-papier-peint-intisse',
 'Guide Complet : Poser son Papier Peint Intissé comme un Pro',
 '<p>Poser du papier peint intissé est bien plus simple que vous ne le pensez. Suivez notre guide étape par étape pour un résultat professionnel.</p>
  <h2>Matériel nécessaire</h2>
  <ul><li>Colle à papier peint intissé</li><li>Rouleau à colle</li><li>Niveau à bulle</li><li>Cutter et règle métallique</li><li>Lissoir</li><li>Éponge</li></ul>
  <h2>Étape 1 : Préparer le mur</h2>
  <p>Le mur doit être propre, sec et lisse. Rebouchez les fissures et poncez les aspérités. Appliquez un apprêt si nécessaire.</p>
  <h2>Étape 2 : Tracer le repère vertical</h2>
  <p>À l\'aide d\'un niveau à bulle, tracez une ligne verticale parfaite qui servira de guide pour votre premier lé.</p>
  <h2>Étape 3 : Encoller le mur</h2>
  <p>Contrairement au papier traditionnel, avec l\'intissé on encole le mur (pas le papier). Étalez la colle sur une surface légèrement plus large que le rouleau.</p>
  <h2>Étape 4 : Poser le papier</h2>
  <p>Dépliez le lé et positionnez-le sur la colle en vous guidant avec votre repère. Lissez du haut vers le bas en chassant les bulles d\'air.</p>',
 'Apprenez à poser votre papier peint intissé seul, étape par étape, avec les conseils de nos experts.',
 'Équipe Itran', 'Tutoriels', 'guide-pose-papier-peint-intisse.png', 8,
 'Guide Pose Papier Peint Intissé | Itran Papier Peint', 'Comment poser du papier peint intissé soi-même. Guide étape par étape par nos experts décoration.',
 1, NOW());

-- ─── SAMPLE ADMIN USER in .env (not DB) — just reminder settings ──────────────
-- Add to your .env file:
--   ADMIN_USER=admin
--   ADMIN_PASS=itran2025!
--   ADMIN_EMAIL=admin@itranpapierpeint.com
--   MAIL_FROM=noreply@itranpapierpeint.com
--   MAIL_FROM_NAME=Itran Papier Peint

-- ─── REVIEWS (sample) ─────────────────────────────────────────────────────────
INSERT INTO reviews (product_id, rating, title, comment, is_verified, is_approved, lang) VALUES
(1, 5, 'Magnifique !', 'Ce papier peint a complètement transformé mon salon. La qualité est exceptionnelle et les couleurs sont exactement comme sur les photos. La livraison était rapide.', 1, 1, 'fr'),
(1, 5, 'Très belle qualité', 'Pose facile, résultat impeccable. Je recommande vivement Itran Papier Peint.', 1, 1, 'fr'),
(2, 4, 'Beau mais attention au raccord', 'Le papier peint est très beau, le raccord de motif demande un peu d\'attention mais le résultat est superbe.', 1, 1, 'fr'),
(3, 5, 'Les enfants adorent !', 'Ma fille est ravie de sa chambre jungle. Le papier peint est bien épais et facile à nettoyer. Parfait !', 1, 1, 'fr');

SELECT 'Seed completed successfully!' AS status;
