<?php

function moderateArticles(): void
{
    requireModerator();
    $search = mb_substr(trim(value($_GET, 'q')), 0, 120);
    view('moderation/articles', [
        'title' => 'Модерация статей', 'articles' => articlesForModeration($search), 'search' => $search,
    ]);
}

function moderateUsers(): void
{
    requireModerator();
    view('moderation/users', ['title' => 'Пользователи', 'accounts' => accountsForModeration()]);
}

function showModerationLog(): void
{
    requireModerator();
    view('moderation/log', ['title' => 'Журнал модерации', 'entries' => moderationLog()]);
}

function moderateRemove(): void
{
    $moderator = requireModerator();
    $article = findArticle((int) value($_POST, 'id'));
    $reason = moderationReason();
    $version = versionById($article['published_version_id'] ?: $article['latest_version_id']);

    transaction(function () use ($moderator, $article, $reason, $version) {
        removeArticle($article['id']);
        logModeration($moderator['id'], 'Удалена статья', $version['title'], $reason);
    });

    if (value($_POST, 'from') === 'article') {
        flashRedirect('Статья удалена.', 'game', ['id' => $article['game_id']]);
    }
    flashRedirect('Статья удалена.', 'moderation', ['q' => mb_substr(value($_POST, 'q'), 0, 120)]);
}

function moderateBan(): void
{
    $moderator = requireModerator();
    $target = userById((int) value($_POST, 'id'));
    if (!$target || $target['role'] !== 'user') {
        stop(403, 'Этот аккаунт недоступен для блокировки.');
    }

    $reason = moderationReason();
    $ban = value($_POST, 'from') !== 'unban';
    $action = $ban ? 'Пользователь заблокирован' : 'Блокировка снята';
    transaction(function () use ($moderator, $target, $ban, $action, $reason) {
        $changed = query('UPDATE users SET banned = ? WHERE id = ? AND banned <> ?', [(int) $ban, $target['id'], (int) $ban]);
        if ($changed->rowCount()) {
            logModeration($moderator['id'], $action, $target['name'], $reason);
        }
    });

    $article = articleById((int) value($_POST, 'article_id'));
    if ($article && $article['user_id'] === $target['id'] && $article['published_version_id']) {
        flashRedirect($action.'.', 'article', ['id' => $article['id']]);
    }
    flashRedirect($action.'.', 'mod-users');
}

function requireModerator(): array
{
    $user = requireUser();
    if ($user['role'] !== 'moderator') {
        stop(403, 'Раздел доступен модераторам.');
    }

    return $user;
}

function moderationReason(): string
{
    $reason = trim(value($_POST, 'reason'));
    if (mb_strlen($reason) < 3 || mb_strlen($reason) > 500) {
        stop(422, 'Укажи причину от 3 до 500 символов.');
    }

    return $reason;
}
