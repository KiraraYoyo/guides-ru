<?php

function articlesForModeration(string $search): array
{
    $pattern = searchPattern($search);

    return query('SELECT a.*, v.title, g.name AS game, u.name AS author
        FROM articles a JOIN article_versions v ON v.id = COALESCE(a.published_version_id, a.latest_version_id)
        JOIN games g ON a.game_id = g.id JOIN users u ON a.user_id = u.id
        WHERE a.deleted_at IS NULL AND (v.title LIKE ? OR v.body LIKE ?)
        ORDER BY a.id DESC LIMIT 50', [$pattern, $pattern])->fetchAll();
}

function accountsForModeration(): array
{
    return query("SELECT id, name, email, banned FROM users WHERE role = 'user' ORDER BY id DESC LIMIT 50")->fetchAll();
}

function moderationLog(): array
{
    return query('SELECT l.*, u.name AS moderator FROM moderation_log l JOIN users u ON u.id = l.moderator_id
        ORDER BY l.id DESC LIMIT 50')->fetchAll();
}

function logModeration(int $moderator, string $action, string $target, string $reason): void
{
    query('INSERT INTO moderation_log (moderator_id, action, target, reason) VALUES (?, ?, ?, ?)', [
        $moderator, $action, $target, $reason,
    ]);
}
