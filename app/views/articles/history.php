<h1>История версий</h1>
<div class="list">
    <?php foreach ($versions as $version): ?>
        <div class="list__item">
            <a href="<?= e(url('article', ['id' => $article['id'], 'version' => $version['number']])) ?>">
                Версия <?= e($version['number']) ?> · <?= e($version['title']) ?>
            </a>
            <p class="meta"><?= $version['published_at'] ? 'Опубликовано' : 'Черновик' ?> · <?= e($version['created_at']) ?></p>
            <?php if ($owner): ?>
                <form method="post" action="<?= e(url('restore')) ?>">
                    <?= csrf() ?>
                    <input type="hidden" name="id" value="<?= e($article['id']) ?>">
                    <input type="hidden" name="version" value="<?= e($version['number']) ?>">
                    <button>Восстановить как черновик</button>
                </form>
            <?php endif ?>
        </div>
    <?php endforeach ?>
</div>
