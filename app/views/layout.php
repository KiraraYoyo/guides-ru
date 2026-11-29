<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Гайды.ру') ?></title>
    <?php if (!empty($editor)): ?>
        <link rel="stylesheet" href="/editor-vendor/easymde.min.css">
        <script src="/editor-vendor/easymde.min.js" defer></script>
        <script src="/editor.js" defer></script>
    <?php endif ?>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<header class="site-header">
    <nav class="wrap">
        <a class="site-header__name" href="/">Гайды.ру</a>
        <a href="<?= e(url('games')) ?>">Игры</a>
        <?php if ($user): ?>
            <a href="<?= e(url('mine')) ?>">Мои статьи</a>
            <a href="<?= e(url('notifications')) ?>">Уведомления</a>
            <?php if ($user['role'] === 'moderator'): ?><a href="<?= e(url('moderation')) ?>">Модерация</a><?php endif ?>
            <form method="post" action="<?= e(url('logout')) ?>">
                <?= csrf() ?>
                <button>Выйти</button>
            </form>
        <?php else: ?>
            <a href="<?= e(url('login')) ?>">Войти</a>
            <a href="<?= e(url('register')) ?>">Регистрация</a>
        <?php endif ?>
    </nav>
</header>
<main class="wrap">
    <?php if ($message !== ''): ?>
        <p class="notice"><?= e($message) ?></p>
    <?php endif ?>
    <?php require __DIR__.'/'.$page.'.php'; ?>
</main>
<?php if ($user && $user['role'] === 'moderator'): ?>
    <?php require __DIR__.'/moderation/dialog.php'; ?>
    <script src="/moderation.js" defer></script>
<?php endif ?>
</body>
</html>
