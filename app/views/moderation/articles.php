<h1>Модерация статей</h1>
<?php require __DIR__.'/nav.php'; ?>
<form class="search">
    <input type="hidden" name="page" value="moderation">
    <label>Поиск по статьям <input type="search" name="q" value="<?= e($search) ?>" maxlength="120" placeholder="Заголовок или текст"></label>
    <button>Найти</button>
</form>
<div class="list">
    <?php foreach ($articles as $article): ?>
        <div class="list__item">
            <?php if ($article['published_version_id']): ?>
                <a href="<?= e(url('article', ['id' => $article['id']])) ?>"><?= e($article['title']) ?></a>
            <?php else: ?>
                <strong><?= e($article['title']) ?></strong>
            <?php endif ?>
            <p class="meta"><?= e($article['game']) ?> · <?= e($article['author']) ?> · <?= $article['published_version_id'] ? 'Опубликовано' : 'Черновик' ?></p>
            <?php moderationButton('Удалить статью', 'mod-remove', $article['id'], $article['title'], q: $search); ?>
        </div>
    <?php endforeach ?>
    <?php if (!$articles): ?><p>Статьи не найдены.</p><?php endif ?>
</div>
