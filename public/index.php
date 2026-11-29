<?php

session_start();
require __DIR__.'/../vendor/autoload.php';
require __DIR__.'/../app/helpers.php';
require __DIR__.'/../app/db.php';
require __DIR__.'/../app/models/User.php';
require __DIR__.'/../app/models/Game.php';
require __DIR__.'/../app/models/Article.php';
require __DIR__.'/../app/models/Subscription.php';
require __DIR__.'/../app/models/Moderation.php';
require __DIR__.'/../app/models/Media.php';
require __DIR__.'/../app/markdown.php';
require __DIR__.'/../app/controllers/HomeController.php';
require __DIR__.'/../app/controllers/GameController.php';
require __DIR__.'/../app/controllers/AuthController.php';
require __DIR__.'/../app/controllers/ArticleController.php';
require __DIR__.'/../app/controllers/EditorController.php';
require __DIR__.'/../app/controllers/SubscriptionController.php';
require __DIR__.'/../app/controllers/ModerationController.php';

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
    'POST preview' => preview(),
    'POST upload' => uploadMedia(),
    'GET media' => showMedia(),
    'GET game-options' => findGames(),
    'GET following' => home(true),
    'POST subscription' => changeSubscription(),
    'GET notifications' => showNotifications(),
    'POST notification-read' => readNotification(),
    'GET moderation' => moderateArticles(),
    'GET mod-users' => moderateUsers(),
    'GET mod-log' => showModerationLog(),
    'POST mod-remove' => moderateRemove(),
    'POST mod-ban' => moderateBan(),
    default => stop(404, 'Страница не найдена.'),
};
