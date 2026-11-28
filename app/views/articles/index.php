<h1>Мои статьи</h1>
<a class="button" href="<?= e(url('edit')) ?>">Новая статья</a>
<div class="list">
    <?php foreach ($articles as $article): ?>
        <div class="list__item">
            <a href="<?= e(url('edit', ['id' => $article['id']])) ?>"><?= e($article['title']) ?></a>
            <p class="meta"><?= $article['published_version_id'] === $article['latest_version_id'] ? 'Опубликовано' : 'Черновик' ?></p>
            <a href="<?= e(url('delete', ['id' => $article['id'], 'from' => 'mine'])) ?>">Удалить</a>
        </div>
    <?php endforeach ?>
    <?php if (!$articles): ?><p>Пока нет статей.</p><?php endif ?>
</div>
