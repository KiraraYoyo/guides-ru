<?php

function createUser(string $name, string $email, string $password): int
{
    query('INSERT INTO users (name, email, password) VALUES (?, ?, ?)', [
        $name, $email, password_hash($password, PASSWORD_ARGON2ID),
    ]);

    return (int) db()->lastInsertId();
}

function userByEmail(string $email): array|false
{
    return query('SELECT * FROM users WHERE email = ?', [$email])->fetch();
}

function userById(int $id): array|false
{
    return query('SELECT id, name, email, role, banned FROM users WHERE id = ?', [$id])->fetch();
}
