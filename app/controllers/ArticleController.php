<?php

function myArticles(): void
{
    $user = requireUser();
    view('articles/index', ['title' => 'Мои статьи', 'articles' => ownArticles($user['id'])]);
}

function showArticle(): void
{
    $article = articleById((int) value($_GET, 'id'));
    if (!$article || !$article['published_at']) {
        stop(404, 'Статья не найдена.');
    }

    view('articles/show', ['title' => $article['title'], 'article' => $article]);
}

function articleForm(): void
{
    $user = requireUser();
    $id = (int) value($_GET, 'id');
    $article = $id ? ownedArticle($id, $user['id']) : [];
    view('articles/form', ['title' => $id ? 'Редактор статьи' : 'Новая статья', 'article' => $article, 'games' => games()]);
}

function saveArticle(): void
{
    $user = requireUser();
    $id = (int) value($_POST, 'id');
    $title = trim(value($_POST, 'title'));
    $body = value($_POST, 'body');
    if ($title === '' || mb_strlen($title) > 180 || mb_strlen($body) > 60000) {
        errorPage('Проверь заголовок и текст.', 'edit', $id ? ['id' => $id] : []);
    }

    if ($id) {
        ownedArticle($id, $user['id']);
        updateArticle($id, $title, $body);
    } else {
        $game = (int) value($_POST, 'game_id');
        $kind = value($_POST, 'kind');
        if (!gameById($game) || !in_array($kind, ['guide', 'walkthrough'], true)) {
            errorPage('Выбери игру и тип статьи.', 'edit');
        }
        $id = createArticle($user['id'], $game, $kind, $title, $body);
    }

    errorPage('Черновик сохранён.', 'edit', ['id' => $id]);
}

function publish(): void
{
    $user = requireUser();
    $article = ownedArticle((int) value($_POST, 'id'), $user['id']);
    if (trim($article['body']) === '') {
        errorPage('Добавь текст перед публикацией.', 'edit', ['id' => $article['id']]);
    }

    publishArticle($article['id']);
    redirect('article', ['id' => $article['id']]);
}

function ownedArticle(int $id, int $owner): array
{
    $article = articleById($id);
    if (!$article) {
        stop(404, 'Статья не найдена.');
    }
    if ($article['user_id'] !== $owner) {
        stop(403, 'Это чужая статья.');
    }

    return $article;
}
