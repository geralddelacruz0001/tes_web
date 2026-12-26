-- ============================================================
-- Galaxy Geometric Library - Database
-- ============================================================
CREATE DATABASE IF NOT EXISTS galaxy_library
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE galaxy_library;

-- ------------------------------------------------------------
-- Library items (the polygons you click)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS library_items (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(120) NOT NULL,
  category    VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  sides       TINYINT UNSIGNED NOT NULL DEFAULT 5,
  color_r     TINYINT UNSIGNED NOT NULL DEFAULT 150,
  color_g     TINYINT UNSIGNED NOT NULL DEFAULT 120,
  color_b     TINYINT UNSIGNED NOT NULL DEFAULT 255,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- RECORD_DATA : emails + messages sent by visitors
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS record_data (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  email       VARCHAR(255) NOT NULL,
  name        VARCHAR(120) DEFAULT NULL,
  subject     VARCHAR(180) DEFAULT NULL,
  message     TEXT NOT NULL,
  item_id     INT DEFAULT NULL,
  ip_address  VARCHAR(45) DEFAULT NULL,
  user_agent  VARCHAR(255) DEFAULT NULL,
  is_read     TINYINT(1) NOT NULL DEFAULT 0,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY idx_email (email),
  KEY idx_created (created_at),
  KEY idx_item (item_id),
  CONSTRAINT fk_record_item
    FOREIGN KEY (item_id) REFERENCES library_items(id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Seed the library items (same 10 as the original JS)
-- ------------------------------------------------------------
INSERT INTO library_items (name, category, description, sides, color_r, color_g, color_b) VALUES
('Nebula UI',       'Component Library', 'A collection of glowing, space-themed UI components with smooth animations and glassmorphism effects.', 5, 150, 120, 255),
('Prism Icons',     'Icon Set',           'Over 500 geometric vector icons designed for modern interfaces. Scalable, customizable, and lightweight.', 4, 120, 160, 255),
('Quantum Grid',    'Layout System',      'A responsive 12-column grid system with advanced breakpoint controls and fluid typography support.', 6, 200, 130, 255),
('Aether Charts',   'Data Visualization', 'Interactive charts and graphs with real-time data binding, animated transitions, and dark-mode support.', 5, 130, 200, 255),
('Flux Motion',     'Animation Toolkit',  'A physics-based animation library for creating smooth, natural motion effects with minimal code.', 3, 255, 150, 220),
('Vertex Forms',    'Form Builder',       'Drag-and-drop form builder with validation, conditional logic, and accessibility built-in.', 4, 180, 180, 255),
('Chromatic Theme', 'Theme Engine',       'Dynamic theming system with CSS variable support, live preview, and automatic dark/light mode.', 6, 150, 120, 255),
('Polygon UI',      'Design System',      'A complete design system featuring geometric components, tokens, and documentation.', 5, 120, 160, 255),
('Strata CSS',      'CSS Framework',      'Utility-first CSS framework with built-in dark mode, responsive helpers, and zero config.', 4, 200, 130, 255),
('Orbit Router',    'Navigation',         'Lightweight client-side router with nested routes, lazy loading, and smooth page transitions.', 6, 130, 200, 255);



-- CREATE TABLE library_items (
--   id INT AUTO_INCREMENT PRIMARY KEY,
--   name VARCHAR(120) NOT NULL,
--   category VARCHAR(120) NOT NULL,
--   description TEXT NOT NULL,
--   sides TINYINT UNSIGNED NOT NULL DEFAULT 5,
--   color_r TINYINT UNSIGNED NOT NULL DEFAULT 150,
--   color_g TINYINT UNSIGNED NOT NULL DEFAULT 120,
--   color_b TINYINT UNSIGNED NOT NULL DEFAULT 255,
--   created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
-- ) ENGINE=InnoDB;

-- CREATE TABLE record_data (
--   id INT AUTO_INCREMENT PRIMARY KEY,
--   email VARCHAR(255) NOT NULL,
--   name VARCHAR(120) DEFAULT NULL,
--   subject VARCHAR(180) DEFAULT NULL,
--   message TEXT NOT NULL,
--   item_id INT DEFAULT NULL,
--   ip_address VARCHAR(45) DEFAULT NULL,
--   user_agent VARCHAR(255) DEFAULT NULL,
--   is_read TINYINT(1) NOT NULL DEFAULT 0,
--   created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
--   KEY idx_email (email),
--   KEY idx_created (created_at),
--   KEY idx_item (item_id),
--   CONSTRAINT fk_record_item FOREIGN KEY (item_id) REFERENCES library_items(id) ON DELETE SET NULL ON UPDATE CASCADE
-- ) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;