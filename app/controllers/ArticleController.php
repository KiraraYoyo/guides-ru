<?php

function myArticles(): void
{
    $user = requireUser();
    view('articles/index', ['title' => 'Мои статьи', 'articles' => ownArticles($user['id'])]);
}

function showArticle(): void
{
    $article = findArticle((int) value($_GET, 'id'));
    $owner = articleOwner($article);
    $number = (int) value($_GET, 'version');
    $version = $number ? versionByNumber($article['id'], $number) : (
        $article['published_version_id'] ? versionById($article['published_version_id']) : false
    );
    if (!$version || (!$version['published_at'] && !$owner)) {
        stop(404, 'Версия не найдена.');
    }

    view('articles/show', ['title' => $version['title'], 'article' => $article, 'version' => $version,
        'html' => markdown($version['body'], mediaForVersion($version['id'])),
    ]);
}

function articleForm(): void
{
    $user = requireUser();
    $id = (int) value($_GET, 'id');
    $article = $id ? ownedArticle($id, $user['id']) : [];
    view('articles/form', [
        'title' => $id ? 'Редактор статьи' : 'Новая статья',
        'article' => $article, 'version' => $id ? versionById($article['latest_version_id']) : [],
        'games' => games(), 'batch' => editorBatch($_GET) ?: bin2hex(random_bytes(16)), 'editor' => true,
    ]);
}

function saveArticle(): void
{
    $user = requireUser();
    $id = (int) value($_POST, 'id');
    $title = trim(value($_POST, 'title'));
    $body = value($_POST, 'body');
    $batch = editorBatch($_POST);
    if ($title === '' || mb_strlen($title) > 180 || mb_strlen($body) > 60000) {
        flashRedirect('Проверь заголовок и текст.', 'edit', $id ? ['id' => $id] : []);
    }

    try {
        if ($id) {
            ownedArticle($id, $user['id']);
            saveVersion($id, $user['id'], $title, $body, $batch);
        } else {
            $game = (int) value($_POST, 'game_id');
            $kind = value($_POST, 'kind');
            if (!gameById($game) || !in_array($kind, ['guide', 'walkthrough'], true)) {
                flashRedirect('Выбери игру и тип статьи.', 'edit');
            }
            $id = createArticle($user['id'], $game, $kind, $title, $body, $batch);
        }
    } catch (MediaLimitException $problem) {
        flashRedirect($problem->getMessage(), 'edit', ($id ? ['id' => $id] : []) + ['batch' => $batch]);
    }

    flashRedirect('Черновик сохранён.', 'edit', ['id' => $id]);
}

function publish(): void
{
    $user = requireUser();
    $article = ownedArticle((int) value($_POST, 'id'), $user['id']);
    if (!publishArticle($article['id'])) {
        flashRedirect('Добавь текст перед публикацией.', 'edit', ['id' => $article['id']]);
    }
    redirect('article', ['id' => $article['id']]);
}

function history(): void
{
    $article = findArticle((int) value($_GET, 'id'));
    $owner = articleOwner($article);
    if (!$article['published_version_id'] && !$owner) {
        stop(404, 'Статья не найдена.');
    }

    view('articles/history', [
        'title' => 'История версий', 'article' => $article,
        'versions' => articleVersions($article['id'], $owner), 'owner' => $owner,
    ]);
}

function restore(): void
{
    $user = requireUser();
    $article = ownedArticle((int) value($_POST, 'id'), $user['id']);
    $version = versionByNumber($article['id'], (int) value($_POST, 'version'));
    if (!$version) {
        stop(404, 'Версия не найдена.');
    }

    try {
        saveVersion($article['id'], $user['id'], $version['title'], $version['body']);
    } catch (MediaLimitException $problem) {
        flashRedirect($problem->getMessage(), 'edit', ['id' => $article['id']]);
    }
    flashRedirect('Версия восстановлена как черновик.', 'edit', ['id' => $article['id']]);
}

function deleteForm(): void
{
    $user = requireUser();
    $article = ownedArticle((int) value($_GET, 'id'), $user['id']);
    $cancel = value($_GET, 'from') === 'mine' ? url('mine') : url('edit', ['id' => $article['id']]);
    view('articles/delete', [
        'title' => 'Удаление статьи', 'article' => $article,
        'version' => versionById($article['latest_version_id']), 'cancel' => $cancel,
    ]);
}

function deleteOwnArticle(): void
{
    $user = requireUser();
    $article = ownedArticle((int) value($_POST, 'id'), $user['id']);
    removeArticle($article['id']);
    flashRedirect('Статья удалена.', 'mine');
}

function findArticle(int $id): array
{
    return articleById($id) ?: stop(404, 'Статья не найдена.');
}

function articleOwner(array $article): bool
{
    $user = currentUser();

    return $user && $user['id'] === $article['user_id'];
}

function ownedArticle(int $id, int $owner): array
{
    $article = findArticle($id);
    if ($article['user_id'] !== $owner) {
        stop(403, 'Это чужая статья.');
    }

    return $article;
}
