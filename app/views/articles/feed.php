<div class="list">
    <?php foreach ($articles as $article): ?>
        <div class="list__item">
            <a href="<?= e(url('article', ['id' => $article['id']])) ?>"><?= e($article['title']) ?></a>
            <p class="meta"><?= e($article['game']) ?> · <?= $article['kind'] === 'guide' ? 'Гайд' : 'Прохождение' ?> · <?= e($article['published_at']) ?></p>
        </div>
    <?php endforeach ?>
    <?php if (!$articles): ?><p>Пока нет опубликованных статей.</p><?php endif ?>
</div>
