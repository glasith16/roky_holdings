CREATE DATABASE IF NOT EXISTS roky_holdings CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE roky_holdings;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admin_password_resets (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  admin_id INT UNSIGNED NOT NULL,
  token_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL UNIQUE,
  expires_at DATETIME NOT NULL,
  used_at DATETIME DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY idx_admin_password_resets_admin_created (admin_id, created_at),
  CONSTRAINT fk_admin_password_resets_admin FOREIGN KEY (admin_id)
    REFERENCES admins(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS projects (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  category VARCHAR(120) NOT NULL,
  location VARCHAR(180) DEFAULT '',
  status ENUM('Completed','Ongoing','Planned') NOT NULL DEFAULT 'Ongoing',
  description TEXT,
  image VARCHAR(255) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS media_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  type ENUM('video','award','exhibition','training') NOT NULL,
  title VARCHAR(180) NOT NULL,
  description TEXT,
  youtube_id VARCHAR(20) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
  image VARCHAR(255) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS project_ratings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  project_id INT UNSIGNED NOT NULL,
  visitor_hash CHAR(64) NOT NULL,
  rating TINYINT UNSIGNED NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_project_visitor_rating (project_id, visitor_hash),
  CONSTRAINT fk_project_ratings_project FOREIGN KEY (project_id)
    REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO media_items (type, title, description, youtube_id)
SELECT 'video', 'Our Company Introduction', 'Discover ROKY Holdings and our engineering solutions.', '1DdXASuK7vg'
WHERE NOT EXISTS (SELECT 1 FROM media_items WHERE youtube_id = '1DdXASuK7vg');

INSERT INTO media_items (type, title, description, youtube_id)
SELECT 'video', 'Product Introduction', 'Explore our water treatment products and solutions.', 'awEi6kL8Bko'
WHERE NOT EXISTS (SELECT 1 FROM media_items WHERE youtube_id = 'awEi6kL8Bko');

CREATE TABLE IF NOT EXISTS inquiries (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(40) DEFAULT '',
  subject VARCHAR(180) DEFAULT '',
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
