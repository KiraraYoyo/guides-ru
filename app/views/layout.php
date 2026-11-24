<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Гайды.ру') ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<header class="site-header">
    <nav class="wrap">
        <a class="site-header__name" href="/">Гайды.ру</a>
    </nav>
</header>
<main class="wrap">
    <?php require __DIR__.'/'.$page.'.php'; ?>
</main>
</body>
</html>
