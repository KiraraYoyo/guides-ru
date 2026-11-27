<?php

function home(): void
{
    view('home', ['title' => 'Игровые гайды и прохождения', 'articles' => feed()]);
}
