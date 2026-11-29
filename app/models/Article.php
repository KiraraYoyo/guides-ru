<?php

function feed(int $game = 0, int $subscriber = 0): array
{
    $sql = 'SELECT a.*, v.title, g.name AS game
        FROM articles a JOIN article_versions v ON v.id = a.published_version_id
        JOIN games g ON g.id = a.game_id WHERE a.deleted_at IS NULL';
    $params = [];
    if ($game) {
        $sql .= ' AND a.game_id = ?';
        $params[] = $game;
    }

    if ($subscriber) {
        $sql .= ' AND a.game_id IN (SELECT game_id FROM subscriptions WHERE user_id = ?)';
        $params[] = $subscriber;
    }

    return query($sql.' ORDER BY a.published_at DESC, a.id DESC LIMIT 50', $params)->fetchAll();
}

function ownArticles(int $owner): array
{
    return query('SELECT a.*, v.title FROM articles a JOIN article_versions v ON v.id = a.latest_version_id
        WHERE a.user_id = ? AND a.deleted_at IS NULL ORDER BY a.id DESC', [$owner])->fetchAll();
}

function articleById(int $id): array|false
{
    return query('SELECT a.*, g.name AS game, u.name AS author, u.role AS author_role, u.banned AS author_banned
        FROM articles a JOIN games g ON g.id = a.game_id JOIN users u ON u.id = a.user_id
        WHERE a.id = ? AND a.deleted_at IS NULL', [$id])->fetch();
}

function createArticle(int $owner, int $game, string $kind, string $title, string $body, string $batch): int
{
    return transaction(function () use ($owner, $game, $kind, $title, $body, $batch) {
        query('INSERT INTO articles (user_id, game_id, kind) VALUES (?, ?, ?)', [$owner, $game, $kind]);
        $id = (int) db()->lastInsertId();
        linkMedia(addVersion($id, $title, $body, 1), $id, $owner, $batch, $body);

        return $id;
    });
}

function saveVersion(int $id, int $owner, string $title, string $body, string $batch = ''): void
{
    transaction(function () use ($id, $owner, $title, $body, $batch) {
        $latest = query('SELECT latest_version_id FROM articles WHERE id = ? FOR UPDATE', [$id])->fetchColumn();
        $version = addVersion($id, $title, $body, versionById($latest)['number'] + 1);
        linkMedia($version, $id, $owner, $batch, $body);
    });
}

function publishArticle(int $id): bool
{
    return transaction(function () use ($id) {
        $article = query('SELECT * FROM articles WHERE id = ? AND deleted_at IS NULL FOR UPDATE', [$id])->fetch();
        if (!$article || trim(versionById($article['latest_version_id'])['body']) === '') {
            return false;
        }

        query('UPDATE article_versions SET published_at = COALESCE(published_at, NOW()) WHERE id = ?', [$article['latest_version_id']]);
        query('UPDATE articles SET published_version_id = latest_version_id, published_at = COALESCE(published_at, NOW()) WHERE id = ?', [$id]);
        if (!$article['published_at']) {
            notifySubscribers($article['game_id'], $id);
        }

        return true;
    });
}

function removeArticle(int $id): void
{
    query('UPDATE articles SET deleted_at = NOW() WHERE id = ? AND deleted_at IS NULL', [$id]);
}

function articleVersions(int $id, bool $owner): array
{
    $visibility = $owner ? '' : ' AND published_at IS NOT NULL';

    return query('SELECT * FROM article_versions WHERE article_id = ?'.$visibility.' ORDER BY number DESC', [$id])->fetchAll();
}

function versionByNumber(int $article, int $number): array|false
{
    return query('SELECT * FROM article_versions WHERE article_id = ? AND number = ?', [$article, $number])->fetch();
}

function versionById(int $id): array|false
{
    return query('SELECT * FROM article_versions WHERE id = ?', [$id])->fetch();
}

function addVersion(int $article, string $title, string $body, int $number): int
{
    query('INSERT INTO article_versions (article_id, title, body, number) VALUES (?, ?, ?, ?)', [
        $article, $title, $body, $number,
    ]);
    $id = (int) db()->lastInsertId();
    query('UPDATE articles SET latest_version_id = ? WHERE id = ?', [$id, $article]);

    return $id;
}
