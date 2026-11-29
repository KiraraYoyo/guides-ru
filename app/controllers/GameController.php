<?php

function gameIndex(): void
{
    $search = mb_substr(trim(value($_GET, 'q')), 0, 120);
    view('games/index', ['title' => 'Игры', 'games' => games($search), 'search' => $search]);
}

function showGame(): void
{
    $game = gameById((int) value($_GET, 'id'));
    if (!$game) {
        stop(404, 'Игра не найдена.');
    }

    $user = currentUser();
    view('games/show', [
        'title' => $game['name'], 'game' => $game, 'articles' => feed($game['id']),
        'follow' => $user ? subscription($user['id'], $game['id']) : false,
    ]);
}
