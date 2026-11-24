<?php

require __DIR__.'/../app/db.php';

db()->exec('CREATE TABLE IF NOT EXISTS migrations (name VARCHAR(120) PRIMARY KEY)');
foreach (glob(__DIR__.'/migrations/*.sql') as $file) {
    $name = basename($file);
    if (query('SELECT name FROM migrations WHERE name = ?', [$name])->fetchColumn()) {
        continue;
    }

    db()->exec(file_get_contents($file));
    query('INSERT INTO migrations (name) VALUES (?)', [$name]);
    echo "$name\n";
}
