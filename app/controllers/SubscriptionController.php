<?php

function changeSubscription(): void
{
    $user = requireUser();
    $game = (int) value($_POST, 'game');
    if (!gameById($game)) {
        stop(404, 'Игра не найдена.');
    }

    match (value($_POST, 'action')) {
        'follow' => followGame($user['id'], $game),
        'unfollow' => unfollowGame($user['id'], $game),
        'bell-on' => setBell($user['id'], $game, true),
        'bell-off' => setBell($user['id'], $game, false),
        default => stop(400, 'Действие не найдено.'),
    };
    redirect('game', ['id' => $game]);
}

function showNotifications(): void
{
    $user = requireUser();
    view('notifications/index', ['title' => 'Уведомления', 'notifications' => notificationsFor($user['id'])]);
}

function readNotification(): void
{
    $user = requireUser();
    markSeen($user['id'], (int) value($_POST, 'id'));
    redirect('notifications');
}
