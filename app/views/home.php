<h1><?= e($title) ?></h1>
<?php if ($user): ?>
    <a class="button" href="<?= e(url('edit')) ?>">Новая статья</a>
<?php endif ?>
<?php require __DIR__.'/articles/feed.php'; ?>
