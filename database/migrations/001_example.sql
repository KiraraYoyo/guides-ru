CREATE TABLE IF NOT EXISTS example_notes (
    id INT PRIMARY KEY,
    text VARCHAR(100) NOT NULL
);
INSERT IGNORE INTO example_notes VALUES (1, 'Первая запись из MySQL');
