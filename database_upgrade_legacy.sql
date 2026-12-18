-- Run once on installations where media_items has category, youtube_url, and thumbnail columns.
ALTER TABLE media_items
  MODIFY category VARCHAR(100) NOT NULL DEFAULT '',
  ADD COLUMN type ENUM('video','award','exhibition','training') DEFAULT NULL AFTER id,
  ADD COLUMN youtube_id VARCHAR(20) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
  ADD COLUMN image VARCHAR(255) DEFAULT '';

UPDATE media_items
SET type = CASE
    WHEN LOWER(category) LIKE '%award%' THEN 'award'
    WHEN LOWER(category) LIKE '%exhibition%' OR LOWER(category) LIKE '%event%' THEN 'exhibition'
    WHEN LOWER(category) LIKE '%training%' THEN 'training'
    WHEN COALESCE(youtube_url, '') <> '' THEN 'video'
    ELSE 'training'
  END,
  youtube_id = CASE
    WHEN youtube_url LIKE '%youtu.be/%'
      THEN SUBSTRING_INDEX(SUBSTRING_INDEX(youtube_url, 'youtu.be/', -1), '?', 1)
    WHEN youtube_url LIKE '%watch?v=%'
      THEN SUBSTRING_INDEX(SUBSTRING_INDEX(youtube_url, 'watch?v=', -1), '&', 1)
    WHEN youtube_url LIKE '%/embed/%'
      THEN SUBSTRING_INDEX(SUBSTRING_INDEX(youtube_url, '/embed/', -1), '?', 1)
    WHEN youtube_url LIKE '%/shorts/%'
      THEN SUBSTRING_INDEX(SUBSTRING_INDEX(youtube_url, '/shorts/', -1), '?', 1)
    ELSE NULL
  END,
  image = COALESCE(thumbnail, '');

UPDATE media_items
SET type = 'training', youtube_id = NULL
WHERE type = 'video'
  AND (youtube_id IS NULL OR youtube_id NOT REGEXP '^[A-Za-z0-9_-]{11}$');

ALTER TABLE media_items
  MODIFY type ENUM('video','award','exhibition','training') NOT NULL;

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
