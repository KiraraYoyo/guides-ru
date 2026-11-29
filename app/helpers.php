<?php

function view(string $page, array $data = []): void
{
    $user = currentUser();
    $message = $_SESSION['message'] ?? '';
    unset($_SESSION['message']);
    extract($data, EXTR_SKIP);
    require __DIR__.'/views/layout.php';
}

function url(string $page, array $params = []): string
{
    return $page === 'home' && !$params ? '/' : '/?'.http_build_query(['page' => $page] + $params);
}

function redirect(string $page, array $params = []): never
{
    header('Location: '.url($page, $params), true, 303);
    exit;
}

function currentUser(): array|false
{
    static $user = null;

    if ($user === null) {
        $user = isset($_SESSION['user_id']) ? userById((int) $_SESSION['user_id']) : false;
        if ($user && $user['banned']) {
            unset($_SESSION['user_id']);
            $user = false;
        }
    }

    return $user;
}

function requireUser(): array
{
    return currentUser() ?: redirect('login');
}

function flashRedirect(string $message, string $page, array $params = []): never
{
    $_SESSION['message'] = $message;
    redirect($page, $params);
}

function stop(int $code, string $text): never
{
    http_response_code($code);
    view('error', ['title' => 'Ошибка', 'text' => $text]);
    exit;
}

function e(mixed $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function value(array $input, string $key): string
{
    return is_string($input[$key] ?? null) ? $input[$key] : '';
}

function token(): string
{
    return $_SESSION['token'] ??= bin2hex(random_bytes(20));
}

function csrf(): string
{
    return '<input type="hidden" name="_token" value="'.e(token()).'">';
}

function checkToken(): void
{
    if (!hash_equals(token(), value($_POST, '_token'))) {
        stop(403, 'Откройте форму ещё раз.');
    }
}

function searchPattern(string $search): string
{
    return '%'.strtr($search, ['\\' => '\\\\', '%' => '\\%', '_' => '\\_']).'%';
}

function jsonResponse(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function moderationButton(string $label, string $page, int $id, string $target, string $from = '', int $article = 0, string $q = ''): void
{
    echo '<button type="button" data-moderation="'.e(url($page)).'" data-id="'.e($id)
        .'" data-target="'.e($target).'" data-from="'.e($from).'" data-article="'.e($article)
        .'" data-q="'.e($q).'">'.e($label).'</button>';
}
