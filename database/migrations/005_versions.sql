CREATE TABLE article_versions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    article_id INT UNSIGNED NOT NULL,
    number INT UNSIGNED NOT NULL,
    title VARCHAR(180) NOT NULL,
    body MEDIUMTEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    published_at DATETIME NULL,
    FOREIGN KEY (article_id) REFERENCES articles(id),
    UNIQUE (article_id, number)
);
INSERT INTO article_versions (article_id, number, title, body, published_at)
SELECT id, 1, title, body, published_at FROM articles;
ALTER TABLE articles ADD latest_version_id INT UNSIGNED NULL, ADD published_version_id INT UNSIGNED NULL;
UPDATE articles a JOIN article_versions v ON v.article_id = a.id
SET a.latest_version_id = v.id, a.published_version_id = IF(a.published_at IS NULL, NULL, v.id);
ALTER TABLE articles DROP COLUMN title, DROP COLUMN body;
