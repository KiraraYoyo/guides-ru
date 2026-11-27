<p><a href="<?= e(url('games')) ?>">Все игры</a></p>
<h1><?= e($game['name']) ?></h1>
<p><?= e($game['description']) ?></p>
<h2>Статьи об игре</h2>
<?php require __DIR__.'/../articles/feed.php'; ?>
