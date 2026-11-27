<?php

function feed(int $game = 0): array
{
    $sql = 'SELECT a.*, g.name AS game FROM articles a JOIN games g ON g.id = a.game_id
        WHERE a.published_at IS NOT NULL AND a.deleted_at IS NULL';
    $params = [];
    if ($game) {
        $sql .= ' AND a.game_id = ?';
        $params[] = $game;
    }

    return query($sql.' ORDER BY a.published_at DESC, a.id DESC LIMIT 50', $params)->fetchAll();
}

function ownArticles(int $owner): array
{
    return query('SELECT * FROM articles WHERE user_id = ? AND deleted_at IS NULL ORDER BY id DESC', [$owner])->fetchAll();
}

function articleById(int $id): array|false
{
    return query('SELECT a.*, g.name AS game, u.name AS author
        FROM articles a JOIN games g ON g.id = a.game_id JOIN users u ON u.id = a.user_id
        WHERE a.id = ? AND a.deleted_at IS NULL', [$id])->fetch();
}

function createArticle(int $owner, int $game, string $kind, string $title, string $body): int
{
    query('INSERT INTO articles (user_id, game_id, kind, title, body) VALUES (?, ?, ?, ?, ?)', [
        $owner, $game, $kind, $title, $body,
    ]);

    return (int) db()->lastInsertId();
}

function updateArticle(int $id, string $title, string $body): void
{
    query('UPDATE articles SET title = ?, body = ? WHERE id = ?', [$title, $body, $id]);
}

function publishArticle(int $id): void
{
    query('UPDATE articles SET published_at = COALESCE(published_at, NOW()) WHERE id = ?', [$id]);
}
