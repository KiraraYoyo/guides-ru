<?php

function view(string $page, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require __DIR__.'/views/layout.php';
}

function e(mixed $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}
