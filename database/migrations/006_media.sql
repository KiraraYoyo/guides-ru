CREATE TABLE media (
    id CHAR(32) PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    article_id INT UNSIGNED NULL,
    batch CHAR(32) NOT NULL,
    format ENUM('jpg', 'png', 'webp', 'mp4') NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (article_id) REFERENCES articles(id)
);
CREATE TABLE version_media (
    version_id INT UNSIGNED NOT NULL,
    media_id CHAR(32) NOT NULL,
    PRIMARY KEY (version_id, media_id),
    FOREIGN KEY (version_id) REFERENCES article_versions(id),
    FOREIGN KEY (media_id) REFERENCES media(id)
);
