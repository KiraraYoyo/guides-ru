<?php

session_start();
require __DIR__.'/../app/helpers.php';
require __DIR__.'/../app/db.php';
require __DIR__.'/../app/models/User.php';
require __DIR__.'/../app/models/Game.php';
require __DIR__.'/../app/models/Article.php';
require __DIR__.'/../app/controllers/HomeController.php';
require __DIR__.'/../app/controllers/GameController.php';
require __DIR__.'/../app/controllers/AuthController.php';
require __DIR__.'/../app/controllers/ArticleController.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$page = value($_GET, 'page') ?: 'home';
if ($method === 'POST') {
    checkToken();
}

match ($method.' '.$page) {
    'GET home' => home(),
    'GET games' => gameIndex(),
    'GET game' => showGame(),
    'GET login' => loginForm(),
    'POST login' => login(),
    'GET register' => registerForm(),
    'POST register' => register(),
    'POST logout' => logout(),
    'GET mine' => myArticles(),
    'GET article' => showArticle(),
    'GET edit' => articleForm(),
    'POST save' => saveArticle(),
    'POST publish' => publish(),
    'GET history' => history(),
    'POST restore' => restore(),
    'GET delete' => deleteForm(),
    'POST delete' => deleteOwnArticle(),
    default => stop(404, 'Страница не найдена.'),
};
