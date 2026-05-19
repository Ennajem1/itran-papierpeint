-- PRODUCTS
CREATE TABLE products (
  id                  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  sku                 VARCHAR(50) NOT NULL UNIQUE,
  slug_fr             VARCHAR(255) NOT NULL UNIQUE,
  slug_ar             VARCHAR(255) UNIQUE,
  slug_en             VARCHAR(255) UNIQUE,
  name_fr             VARCHAR(255) NOT NULL,
  name_ar             VARCHAR(255),
  name_en             VARCHAR(255),
  desc_fr             LONGTEXT,
  desc_ar             LONGTEXT,
  desc_en             LONGTEXT,
  short_desc_fr       TEXT,
  short_desc_ar       TEXT,
  short_desc_en       TEXT,
  meta_title_fr       VARCHAR(70),
  meta_desc_fr        VARCHAR(160),
  meta_title_ar       VARCHAR(70),
  meta_desc_ar        VARCHAR(160),
  meta_title_en       VARCHAR(70),
  meta_desc_en        VARCHAR(160),
  price               DECIMAL(10,2) NOT NULL,        -- Price in MAD
  price_promo         DECIMAL(10,2) DEFAULT NULL,
  price_b2b           DECIMAL(10,2) DEFAULT NULL,
  price_per_m2        DECIMAL(10,2) DEFAULT NULL,    -- For cost estimator
  stock_qty           INT DEFAULT 0,
  -- Wallpaper technical specs for cost estimator:
  roll_width_cm       DECIMAL(5,2) DEFAULT 53.00,    -- Standard roll width
  roll_length_m       DECIMAL(5,2) DEFAULT 10.00,    -- Standard roll length
  pattern_repeat_cm   DECIMAL(5,2) DEFAULT 0,
  coverage_m2_per_roll DECIMAL(6,2),                 -- Auto-calculated
  material            VARCHAR(100),
  finish              VARCHAR(100),
  country_origin      VARCHAR(100),
  brand               VARCHAR(100),
  is_sample_available TINYINT DEFAULT 1,
  sample_price        DECIMAL(5,2) DEFAULT 15.00,
  is_featured         TINYINT DEFAULT 0,
  is_new              TINYINT DEFAULT 1,
  is_active           TINYINT DEFAULT 1,
  views               INT DEFAULT 0,
  avg_rating          DECIMAL(3,2) DEFAULT 0.00,
  review_count        INT DEFAULT 0,
  sort_order          INT DEFAULT 0,
  created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_slug_fr (slug_fr),
  INDEX idx_active_featured (is_active, is_featured),
  INDEX idx_price (price),
  FULLTEXT INDEX ft_search_fr (name_fr, desc_fr, short_desc_fr),
  FULLTEXT INDEX ft_search_ar (name_ar, desc_ar),
  FULLTEXT INDEX ft_search_en (name_en, desc_en)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- PRODUCT IMAGES (multiple images per product)
CREATE TABLE product_images (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  product_id  INT UNSIGNED NOT NULL,
  filename    VARCHAR(255) NOT NULL,        -- Stored as WebP
  alt_fr      VARCHAR(255),
  alt_ar      VARCHAR(255),
  alt_en      VARCHAR(255),
  is_primary  TINYINT DEFAULT 0,
  sort_order  INT DEFAULT 0,
  PRIMARY KEY (id),
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- PRODUCT COLOR VARIANTS
CREATE TABLE product_variants (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  product_id  INT UNSIGNED NOT NULL,
  color_name_fr VARCHAR(100),
  color_name_ar VARCHAR(100),
  color_hex   VARCHAR(7),               -- e.g., #c9a96e
  color_image VARCHAR(255),             -- Swatch image
  sku_suffix  VARCHAR(20),
  price_diff  DECIMAL(8,2) DEFAULT 0,
  stock_qty   INT DEFAULT 0,
  is_active   TINYINT DEFAULT 1,
  PRIMARY KEY (id),
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- CATEGORIES (self-referencing for subcategories)
CREATE TABLE categories (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  parent_id   INT UNSIGNED DEFAULT NULL,
  slug_fr     VARCHAR(100) NOT NULL UNIQUE,
  slug_ar     VARCHAR(100) UNIQUE,
  slug_en     VARCHAR(100) UNIQUE,
  name_fr     VARCHAR(100) NOT NULL,
  name_ar     VARCHAR(100),
  name_en     VARCHAR(100),
  desc_fr     TEXT,
  desc_ar     TEXT,
  desc_en     TEXT,
  seo_text_fr TEXT,                     -- Long SEO paragraph for category page
  meta_title_fr VARCHAR(70),
  meta_desc_fr  VARCHAR(160),
  meta_title_ar VARCHAR(70),
  meta_desc_ar  VARCHAR(160),
  meta_title_en VARCHAR(70),
  meta_desc_en  VARCHAR(160),
  image       VARCHAR(255),
  icon        VARCHAR(50),
  sort_order  INT DEFAULT 0,
  is_active   TINYINT DEFAULT 1,
  PRIMARY KEY (id),
  FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- CUSTOMERS
CREATE TABLE customers (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  email           VARCHAR(255) NOT NULL UNIQUE,
  password_hash   VARCHAR(255),
  first_name      VARCHAR(100),
  last_name       VARCHAR(100),
  phone           VARCHAR(20),
  whatsapp        VARCHAR(20),
  address         TEXT,
  city            VARCHAR(100),
  customer_type   ENUM('b2c','b2b','pro') DEFAULT 'b2c',
  preferred_lang  ENUM('fr','ar','en') DEFAULT 'fr',
  newsletter      TINYINT DEFAULT 0,
  email_verified  TINYINT DEFAULT 0,
  verify_token    VARCHAR(100),
  reset_token     VARCHAR(100),
  reset_expires   DATETIME,
  total_orders    INT DEFAULT 0,
  total_spent     DECIMAL(12,2) DEFAULT 0,
  is_active       TINYINT DEFAULT 1,
  last_login      TIMESTAMP NULL,
  created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ORDERS
CREATE TABLE orders (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_number    VARCHAR(20) NOT NULL UNIQUE,  -- IPP-2025-00001
  customer_id     INT UNSIGNED DEFAULT NULL,
  status          ENUM('pending','confirmed','processing','shipped','delivered',
                       'cancelled','refunded') DEFAULT 'pending',
  payment_method  ENUM('cod','bank_transfer','card','whatsapp') DEFAULT 'cod',
  payment_status  ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
  subtotal        DECIMAL(10,2) NOT NULL,
  discount_amount DECIMAL(10,2) DEFAULT 0,
  shipping_cost   DECIMAL(10,2) DEFAULT 0,
  tax_amount      DECIMAL(10,2) DEFAULT 0,
  total           DECIMAL(10,2) NOT NULL,
  coupon_code     VARCHAR(50),
  -- Shipping info
  shipping_first_name VARCHAR(100),
  shipping_last_name  VARCHAR(100),
  shipping_email      VARCHAR(255),
  shipping_phone      VARCHAR(20),
  shipping_address    TEXT,
  shipping_city       VARCHAR(100),
  shipping_notes      TEXT,
  -- Meta
  lang            ENUM('fr','ar','en') DEFAULT 'fr',
  ip_address      VARCHAR(45),
  user_agent      TEXT,
  admin_notes     TEXT,
  created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL,
  INDEX idx_status (status),
  INDEX idx_order_number (order_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ORDER ITEMS
CREATE TABLE order_items (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id    INT UNSIGNED NOT NULL,
  product_id  INT UNSIGNED NOT NULL,
  variant_id  INT UNSIGNED DEFAULT NULL,
  name        VARCHAR(255) NOT NULL,    -- Snapshot at time of purchase
  sku         VARCHAR(50),
  price       DECIMAL(10,2) NOT NULL,
  quantity    INT NOT NULL DEFAULT 1,
  total       DECIMAL(10,2) NOT NULL,
  -- Cost estimator data (what the customer provided):
  room_data   JSON,   -- {"width":4.5,"height":2.8,"doors":1,"windows":2,"rolls":8}
  PRIMARY KEY (id),
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- SAMPLE ORDERS (Killer feature — First in Morocco)
CREATE TABLE sample_orders (
  id                  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  product_id          INT UNSIGNED NOT NULL,
  variant_id          INT UNSIGNED DEFAULT NULL,
  customer_name       VARCHAR(200) NOT NULL,
  customer_email      VARCHAR(255) NOT NULL,
  customer_phone      VARCHAR(20) NOT NULL,
  address             TEXT NOT NULL,
  city                VARCHAR(100) NOT NULL,
  amount_paid         DECIMAL(5,2) NOT NULL DEFAULT 15.00,
  status              ENUM('pending','processing','sent','delivered',
                           'converted','cancelled') DEFAULT 'pending',
  converted_order_id  INT UNSIGNED DEFAULT NULL,
  tracking_number     VARCHAR(100),
  admin_notes         TEXT,
  created_at          TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- REVIEWS
CREATE TABLE reviews (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  product_id  INT UNSIGNED NOT NULL,
  customer_id INT UNSIGNED DEFAULT NULL,
  order_id    INT UNSIGNED DEFAULT NULL,   -- Only verified purchase can review
  rating      TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
  title       VARCHAR(255),
  comment     TEXT,
  photos      JSON,                        -- Array of uploaded photo filenames
  is_verified TINYINT DEFAULT 0,          -- Verified purchase
  is_approved TINYINT DEFAULT 0,          -- Admin moderated
  lang        ENUM('fr','ar','en') DEFAULT 'fr',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- BLOG POSTS
CREATE TABLE blog_posts (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug_fr         VARCHAR(255) NOT NULL UNIQUE,
  slug_ar         VARCHAR(255) UNIQUE,
  slug_en         VARCHAR(255) UNIQUE,
  title_fr        VARCHAR(255) NOT NULL,
  title_ar        VARCHAR(255),
  title_en        VARCHAR(255),
  content_fr      LONGTEXT,
  content_ar      LONGTEXT,
  content_en      LONGTEXT,
  excerpt_fr      TEXT,
  excerpt_ar      TEXT,
  excerpt_en      TEXT,
  featured_image  VARCHAR(255),
  author          VARCHAR(100) DEFAULT 'Équipe Itran',
  category        VARCHAR(100),
  tags            JSON,
  meta_title_fr   VARCHAR(70),
  meta_desc_fr    VARCHAR(160),
  meta_title_ar   VARCHAR(70),
  meta_desc_ar    VARCHAR(160),
  meta_title_en   VARCHAR(70),
  meta_desc_en    VARCHAR(160),
  reading_time    INT DEFAULT 5,          -- Minutes, auto-calculated
  views           INT DEFAULT 0,
  is_published    TINYINT DEFAULT 0,
  published_at    TIMESTAMP NULL,
  created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- INQUIRIES (B2B, contact, pro requests)
CREATE TABLE inquiries (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  type        ENUM('contact','b2b','pro','sample_request','custom') DEFAULT 'contact',
  name        VARCHAR(200) NOT NULL,
  email       VARCHAR(255) NOT NULL,
  phone       VARCHAR(20),
  company     VARCHAR(200),
  city        VARCHAR(100),
  subject     VARCHAR(255),
  message     TEXT NOT NULL,
  product_id  INT UNSIGNED DEFAULT NULL,   -- Related product if applicable
  status      ENUM('new','read','replied','closed') DEFAULT 'new',
  admin_reply TEXT,
  lang        ENUM('fr','ar','en') DEFAULT 'fr',
  ip_address  VARCHAR(45),
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- SITE SETTINGS (key-value store for admin configurable settings)
CREATE TABLE settings (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  value       LONGTEXT,
  type        ENUM('text','textarea','number','boolean','json','html') DEFAULT 'text',
  group_name  VARCHAR(50) DEFAULT 'general',
  label_fr    VARCHAR(255),
  label_en    VARCHAR(255),
  updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default settings INSERT:
INSERT INTO settings (setting_key, value, type, group_name) VALUES
('site_name', 'Itran Papier Peint', 'text', 'general'),
('site_tagline_fr', 'Votre mur, votre histoire.', 'text', 'general'),
('site_tagline_ar', 'جدارك، قصتك.', 'text', 'general'),
('phone_primary', '+212-XXX-XXXXXX', 'text', 'contact'),
('whatsapp_number', '+212XXXXXXXXX', 'text', 'contact'),
('email_contact', 'contact@itranpapierpeint.com', 'text', 'contact'),
('address', 'Casablanca, Maroc', 'text', 'contact'),
('ga4_measurement_id', '', 'text', 'analytics'),
('meta_pixel_id', '', 'text', 'analytics'),
('google_search_console_verification', '', 'text', 'seo'),
('shipping_free_threshold', '500', 'number', 'shipping'),
('shipping_cost_default', '50', 'number', 'shipping'),
('sample_price_default', '15', 'number', 'products'),
('maintenance_mode', '0', 'boolean', 'general'),
('google_maps_key', '', 'text', 'integrations'),
('instagram_url', '', 'text', 'social'),
('facebook_url', '', 'text', 'social'),
('tiktok_url', '', 'text', 'social'),
('pinterest_url', '', 'text', 'social');
