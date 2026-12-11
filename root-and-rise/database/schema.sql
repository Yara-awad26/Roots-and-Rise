-- ==========================================================================
-- ROOT & RISE: database schema (MySQL / MariaDB, XAMPP)
-- Import it in phpMyAdmin (Import tab), then import seed.sql.
-- ==========================================================================

CREATE DATABASE IF NOT EXISTS root_and_rise CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE root_and_rise;

-- ---------- Accounts ----------
CREATE TABLE users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Children (every child belongs to one user) ----------
CREATE TABLE children (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  name VARCHAR(60) NOT NULL,
  birth_date DATE NOT NULL,
  blood_type VARCHAR(3) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_children_user (user_id),
  CONSTRAINT fk_children_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Vaccination schedule and what each child received ----------
CREATE TABLE vaccines (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  code VARCHAR(30) NOT NULL,
  name VARCHAR(150) NOT NULL,
  protects VARCHAR(255) NOT NULL,
  age_months INT NOT NULL,
  age_label VARCHAR(80) NOT NULL,
  track_until_months INT NOT NULL,
  sort_order INT NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_vaccines_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE child_vaccinations (
  child_id INT UNSIGNED NOT NULL,
  vaccine_id INT UNSIGNED NOT NULL,
  date_given DATE NULL,
  PRIMARY KEY (child_id, vaccine_id),
  CONSTRAINT fk_cv_child FOREIGN KEY (child_id) REFERENCES children (id) ON DELETE CASCADE,
  CONSTRAINT fk_cv_vaccine FOREIGN KEY (vaccine_id) REFERENCES vaccines (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Growth measurements (numbers only) ----------
CREATE TABLE growth_records (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  child_id INT UNSIGNED NOT NULL,
  measured_at DATE NOT NULL,
  weight_kg DECIMAL(5,2) NOT NULL,
  height_cm DECIMAL(5,1) NOT NULL,
  head_cm DECIMAL(4,1) NULL,
  PRIMARY KEY (id),
  KEY idx_growth_child (child_id),
  CONSTRAINT fk_growth_child FOREIGN KEY (child_id) REFERENCES children (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Medical report prepared by the parent (not an official record) ----------
CREATE TABLE medical_reports (
  child_id INT UNSIGNED NOT NULL,
  allergies VARCHAR(300) NOT NULL DEFAULT '',
  chronic VARCHAR(300) NOT NULL DEFAULT '',
  medications VARCHAR(300) NOT NULL DEFAULT '',
  notes VARCHAR(500) NOT NULL DEFAULT '',
  PRIMARY KEY (child_id),
  CONSTRAINT fk_report_child FOREIGN KEY (child_id) REFERENCES children (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE report_illnesses (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  child_id INT UNSIGNED NOT NULL,
  illness_date DATE NULL,
  description VARCHAR(150) NOT NULL,
  PRIMARY KEY (id),
  KEY idx_illness_child (child_id),
  CONSTRAINT fk_illness_child FOREIGN KEY (child_id) REFERENCES children (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Library: articles, guides, checklists and videos ----------
-- type: article | guide | checklist | video.  A video has a YouTube id.
CREATE TABLE articles (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug VARCHAR(80) NOT NULL,
  title VARCHAR(200) NOT NULL,
  summary VARCHAR(300) NOT NULL,
  category VARCHAR(20) NOT NULL,
  type VARCHAR(20) NOT NULL,
  read_minutes INT NOT NULL,
  video_id VARCHAR(20) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_articles_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE article_age_groups (
  article_id INT UNSIGNED NOT NULL,
  age_group VARCHAR(10) NOT NULL,
  PRIMARY KEY (article_id, age_group),
  CONSTRAINT fk_aag_article FOREIGN KEY (article_id) REFERENCES articles (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- block_type: h (heading) | p (paragraph) | ul (list, one item per line)
CREATE TABLE article_blocks (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  article_id INT UNSIGNED NOT NULL,
  sort_order INT NOT NULL,
  block_type VARCHAR(5) NOT NULL,
  content TEXT NOT NULL,
  PRIMARY KEY (id),
  KEY idx_blocks_article (article_id),
  CONSTRAINT fk_blocks_article FOREIGN KEY (article_id) REFERENCES articles (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE article_sources (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  article_id INT UNSIGNED NOT NULL,
  sort_order INT NOT NULL,
  name VARCHAR(200) NOT NULL,
  url VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  KEY idx_sources_article (article_id),
  CONSTRAINT fk_sources_article FOREIGN KEY (article_id) REFERENCES articles (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE saved_articles (
  user_id INT UNSIGNED NOT NULL,
  article_id INT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, article_id),
  CONSTRAINT fk_saved_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_saved_article FOREIGN KEY (article_id) REFERENCES articles (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Guidance by situation and age band (rule-based, no AI, no diagnosis) ----------
CREATE TABLE situations (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug VARCHAR(30) NOT NULL,
  title VARCHAR(100) NOT NULL,
  intro VARCHAR(255) NOT NULL,
  sort_order INT NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_situations_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE situation_articles (
  situation_id INT UNSIGNED NOT NULL,
  article_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (situation_id, article_id),
  CONSTRAINT fk_sa_situation FOREIGN KEY (situation_id) REFERENCES situations (id) ON DELETE CASCADE,
  CONSTRAINT fk_sa_article FOREIGN KEY (article_id) REFERENCES articles (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- age_band: 0-1 | 1-6 | 6-18.   kind: normal | do | avoid | emergency | see_doctor
-- situation_id NULL = emergency signs that apply to every situation
-- (age_band '0-1' for infants, '*' for every other age band).
CREATE TABLE guidance_entries (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  situation_id INT UNSIGNED NULL,
  age_band VARCHAR(6) NOT NULL,
  kind VARCHAR(12) NOT NULL,
  content VARCHAR(400) NOT NULL,
  sort_order INT NOT NULL,
  PRIMARY KEY (id),
  KEY idx_guidance_lookup (situation_id, age_band),
  CONSTRAINT fk_guidance_situation FOREIGN KEY (situation_id) REFERENCES situations (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE guidance_sources (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(200) NOT NULL,
  url VARCHAR(255) NOT NULL,
  sort_order INT NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Mother section ("صحتك") ----------
-- status: active | born.  When the mother presses "تمت الولادة", the birth date she
-- types becomes the new child's birth date, and child_id points to that child.
CREATE TABLE pregnancies (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  due_date DATE NOT NULL,
  status VARCHAR(10) NOT NULL DEFAULT 'active',
  birth_date DATE NULL,
  child_id INT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_pregnancies_user (user_id),
  CONSTRAINT fk_preg_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_preg_child FOREIGN KEY (child_id) REFERENCES children (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pregnancy_checkups (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  pregnancy_id INT UNSIGNED NOT NULL,
  checkup_date DATE NOT NULL,
  title VARCHAR(120) NOT NULL,
  PRIMARY KEY (id),
  KEY idx_checkups_pregnancy (pregnancy_id),
  CONSTRAINT fk_checkup_preg FOREIGN KEY (pregnancy_id) REFERENCES pregnancies (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Fixed lists shown on the mother pages. section examples: trimester1, trimester2,
-- trimester3, pregnancy_emergency, pregnancy_doctor, postpartum_recovery,
-- postpartum_feeding, postpartum_mood_normal, postpartum_mood_doctor,
-- postpartum_doctor, postpartum_emergency.
CREATE TABLE mother_content (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  section VARCHAR(40) NOT NULL,
  content VARCHAR(400) NOT NULL,
  sort_order INT NOT NULL,
  PRIMARY KEY (id),
  KEY idx_mother_section (section)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Hospital bag checklist: the master list, and what each user ticked
CREATE TABLE bag_items (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  category VARCHAR(20) NOT NULL,
  name VARCHAR(120) NOT NULL,
  sort_order INT NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_bag_items (
  user_id INT UNSIGNED NOT NULL,
  bag_item_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (user_id, bag_item_id),
  CONSTRAINT fk_ubi_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_ubi_item FOREIGN KEY (bag_item_id) REFERENCES bag_items (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
