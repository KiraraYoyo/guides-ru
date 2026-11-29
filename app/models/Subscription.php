<?php

function subscription(int $user, int $game): array|false
{
    return query('SELECT bell FROM subscriptions WHERE user_id = ? AND game_id = ?', [$user, $game])->fetch();
}

function followGame(int $user, int $game): void
{
    query('INSERT IGNORE INTO subscriptions (user_id, game_id) VALUES (?, ?)', [$user, $game]);
}

function unfollowGame(int $user, int $game): void
{
    query('DELETE FROM subscriptions WHERE user_id = ? AND game_id = ?', [$user, $game]);
}

function setBell(int $user, int $game, bool $enabled): void
{
    query('UPDATE subscriptions SET bell = ? WHERE user_id = ? AND game_id = ?', [(int) $enabled, $user, $game]);
}

function notifySubscribers(int $game, int $article): void
{
    query('INSERT IGNORE INTO notifications (user_id, article_id)
        SELECT s.user_id, ? FROM subscriptions s JOIN users u ON u.id = s.user_id
        WHERE s.game_id = ? AND s.bell = 1 AND u.banned = 0', [$article, $game]);
}

function notificationsFor(int $user): array
{
    return query('SELECT n.*, v.title, g.name AS game FROM notifications n
        JOIN articles a ON a.id = n.article_id
        JOIN article_versions v ON v.id = a.published_version_id
        JOIN games g ON g.id = a.game_id
        WHERE n.user_id = ? AND a.deleted_at IS NULL ORDER BY n.id DESC LIMIT 50', [$user])->fetchAll();
}

function markSeen(int $user, int $id): void
{
    query('UPDATE notifications SET seen = 1 WHERE id = ? AND user_id = ?', [$id, $user]);
}
