<p><a href="<?= e(url('games')) ?>">Все игры</a></p>
<h1><?= e($game['name']) ?></h1>
<p><?= e($game['description']) ?></p>
<?php if ($user) require __DIR__.'/subscription.php'; ?>
<h2>Статьи об игре</h2>
<?php require __DIR__.'/../articles/feed.php'; ?>
