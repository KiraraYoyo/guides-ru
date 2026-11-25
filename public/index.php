<?php

session_start();
require __DIR__.'/../app/helpers.php';
require __DIR__.'/../app/db.php';
require __DIR__.'/../app/models/User.php';
require __DIR__.'/../app/controllers/HomeController.php';
require __DIR__.'/../app/controllers/AuthController.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$page = value($_GET, 'page') ?: 'home';
if ($method === 'POST') {
    checkToken();
}

match ($method.' '.$page) {
    'GET home' => home(),
    'GET login' => loginForm(),
    'POST login' => login(),
    'GET register' => registerForm(),
    'POST register' => register(),
    'POST logout' => logout(),
    default => stop(404, 'Страница не найдена.'),
};
