<?php

function home(bool $following = false): void
{
    $user = $following ? requireUser() : false;
    view('home', [
        'title' => 'Игровые гайды и прохождения',
        'articles' => feed(subscriber: $user['id'] ?? 0), 'following' => $following,
    ]);
}
