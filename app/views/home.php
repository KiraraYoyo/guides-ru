<h1><?= e($title) ?></h1>
<?php if ($user): ?>
    <div class="actions">
        <?php if ($following): ?>
            <a href="/">Все статьи</a> <strong>По подпискам</strong>
        <?php else: ?>
            <strong>Все статьи</strong> <a href="<?= e(url('following')) ?>">По подпискам</a>
        <?php endif ?>
    </div>
    <a class="button" href="<?= e(url('edit')) ?>">Новая статья</a>
<?php endif ?>
<?php require __DIR__.'/articles/feed.php'; ?>
