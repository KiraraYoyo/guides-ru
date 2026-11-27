CREATE TABLE IF NOT EXISTS games (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL UNIQUE,
    description VARCHAR(350) NOT NULL DEFAULT ''
);
INSERT IGNORE INTO games (name, description) VALUES
    ('Minecraft', 'Строительство и выживание.'),
    ('Terraria', 'Исследование мира и битвы с боссами.'),
    ('Stardew Valley', 'Ферма и жизнь в небольшом городе.'),
    ('Hollow Knight', 'Приключение в подземном королевстве.'),
    ('Portal 2', 'Головоломки с порталами.');
