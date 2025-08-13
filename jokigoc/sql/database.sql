-- SQL schema for jokigoc
CREATE DATABASE IF NOT EXISTS `jokigoc` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `jokigoc`;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','editor') NOT NULL DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS settings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `key` VARCHAR(100) NOT NULL UNIQUE,
  value TEXT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS service_categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  type ENUM('IT','Non-IT') NOT NULL,
  slug VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS services (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL,
  description TEXT,
  price_min INT UNSIGNED DEFAULT NULL,
  price_max INT UNSIGNED DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  FOREIGN KEY (category_id) REFERENCES service_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS template_categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS templates (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED,
  title VARCHAR(150) NOT NULL,
  slug VARCHAR(160) NOT NULL UNIQUE,
  description TEXT,
  price INT UNSIGNED DEFAULT 0,
  thumbnail_path VARCHAR(255) DEFAULT NULL,
  preview_path VARCHAR(255) DEFAULT NULL,
  file_path VARCHAR(255) DEFAULT NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'published',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES template_categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_code VARCHAR(20) NOT NULL UNIQUE,
  order_type ENUM('service','template') NOT NULL,
  service_id INT UNSIGNED DEFAULT NULL,
  template_id INT UNSIGNED DEFAULT NULL,
  customer_name VARCHAR(120) NOT NULL,
  email VARCHAR(150) DEFAULT NULL,
  phone VARCHAR(30) DEFAULT NULL,
  notes TEXT,
  preferred_channel ENUM('wa','email') DEFAULT 'wa',
  attachment_path VARCHAR(255) DEFAULT NULL,
  status ENUM('new','process','done','cancel') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL,
  FOREIGN KEY (template_id) REFERENCES templates(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS portfolio (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  type ENUM('IT','Non-IT') NOT NULL,
  description TEXT,
  images_json JSON DEFAULT NULL,
  external_link VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Seeds
INSERT IGNORE INTO admins (username, password_hash, role) VALUES
('admin', '$2y$10$4k1R9p8SRfZQ2aS9qj9X6eK8yFhE3o5nYqfD0M0rW2x8lU1L9V6wC', 'admin');
-- password is: Admin@123 (change later)

INSERT IGNORE INTO settings(`key`, value) VALUES
('site_name', 'JokiGoC'),
('wa_number', '081270934893'),
('instagram', 'your_instagram'),
('email', 'admin@example.com');

-- Default categories and sample services/templates
INSERT IGNORE INTO service_categories(name, type, slug) VALUES
('Template & Desain', 'IT', 'template-desain'),
('Pembuatan Website', 'IT', 'pembuatan-website'),
('Pembuatan Mobile Apps', 'IT', 'pembuatan-mobile-apps'),
('Joki Tugas IT', 'IT', 'joki-tugas-it'),
('Joki Sekolah/Kuliah', 'Non-IT', 'joki-sekolah-kuliah'),
('Pengetikan', 'Non-IT', 'pengetikan'),
('Penerjemahan', 'Non-IT', 'penerjemahan'),
('Pembuatan PPT', 'Non-IT', 'pembuatan-ppt');

INSERT IGNORE INTO services(category_id, title, description, price_min, price_max, is_active)
SELECT id, 'Landing Page Modern', 'Landing page cepat dan SEO friendly', 300000, 1500000, 1 FROM service_categories WHERE slug = 'pembuatan-website';

INSERT IGNORE INTO template_categories(name, slug) VALUES ('Umum', 'umum');



