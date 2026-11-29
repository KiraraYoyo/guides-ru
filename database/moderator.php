<?php

require __DIR__.'/../app/db.php';

$email = mb_strtolower(trim($argv[1] ?? ''));
$user = query('SELECT id FROM users WHERE email = ? AND banned = 0', [$email])->fetchColumn();
if (!$user) {
    fwrite(STDERR, "Активный аккаунт не найден.\n");
    exit(1);
}

query("UPDATE users SET role = 'moderator' WHERE id = ?", [$user]);
echo "Модератор назначен.\n";
