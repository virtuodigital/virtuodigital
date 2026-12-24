-- Family landing pages: Jesus (photography) and Joel (talent portfolio).
-- SQLite schema. Applied by bin/setup.php and includes/bootstrap.php.

PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS owners (
    site TEXT PRIMARY KEY CHECK (site IN ('jesus', 'joel')),
    password_hash TEXT NOT NULL,
    updated_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS login_attempts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    site TEXT NOT NULL,
    ip TEXT NOT NULL,
    attempted_at INTEGER NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_login_attempts_site_ip
    ON login_attempts (site, ip, attempted_at);

CREATE TABLE IF NOT EXISTS jesus_categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    sort_order INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS jesus_images (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    category_id INTEGER,
    title TEXT NOT NULL,
    caption TEXT NOT NULL DEFAULT '',
    filename TEXT NOT NULL,
    thumb_filename TEXT NOT NULL,
    width INTEGER NOT NULL,
    height INTEGER NOT NULL,
    bytes INTEGER NOT NULL DEFAULT 0,
    sort_order INTEGER NOT NULL DEFAULT 0,
    is_published INTEGER NOT NULL DEFAULT 1,
    created_at TEXT NOT NULL,
    FOREIGN KEY (category_id) REFERENCES jesus_categories(id) ON DELETE SET NULL
);

CREATE INDEX IF NOT EXISTS idx_jesus_images_sort
    ON jesus_images (sort_order, id);
CREATE INDEX IF NOT EXISTS idx_jesus_images_category
    ON jesus_images (category_id, is_published, sort_order);

CREATE TABLE IF NOT EXISTS joel_settings (
    key TEXT PRIMARY KEY,
    value TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS joel_shoots (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    summary TEXT NOT NULL DEFAULT '',
    year TEXT NOT NULL DEFAULT '',
    sort_order INTEGER NOT NULL DEFAULT 0,
    is_published INTEGER NOT NULL DEFAULT 1
);

CREATE INDEX IF NOT EXISTS idx_joel_shoots_sort
    ON joel_shoots (sort_order, id);

CREATE TABLE IF NOT EXISTS joel_photos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    shoot_id INTEGER,
    title TEXT NOT NULL,
    filename TEXT NOT NULL,
    thumb_filename TEXT NOT NULL,
    width INTEGER NOT NULL,
    height INTEGER NOT NULL,
    bytes INTEGER NOT NULL DEFAULT 0,
    sort_order INTEGER NOT NULL DEFAULT 0,
    is_published INTEGER NOT NULL DEFAULT 1,
    created_at TEXT NOT NULL,
    FOREIGN KEY (shoot_id) REFERENCES joel_shoots(id) ON DELETE SET NULL
);

CREATE INDEX IF NOT EXISTS idx_joel_photos_shoot
    ON joel_photos (shoot_id, is_published, sort_order);

CREATE TABLE IF NOT EXISTS joel_experience (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    kind TEXT NOT NULL,
    title TEXT NOT NULL,
    organization TEXT NOT NULL DEFAULT '',
    year TEXT NOT NULL DEFAULT '',
    detail TEXT NOT NULL DEFAULT '',
    sort_order INTEGER NOT NULL DEFAULT 0,
    is_published INTEGER NOT NULL DEFAULT 1
);

CREATE INDEX IF NOT EXISTS idx_joel_experience_sort
    ON joel_experience (sort_order, id);
