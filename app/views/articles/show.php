<div class="article">
<a href="<?= e(url('game', ['id' => $article['game_id']])) ?>"><?= e($article['game']) ?></a>
<h1><?= e($version['title']) ?></h1>
<p class="meta"><?= $article['kind'] === 'guide' ? 'Гайд' : 'Прохождение' ?> · Версия <?= e($version['number']) ?></p>
<div class="markdown"><?= $html ?></div>
<div class="article__footer">
    <div>Автор <strong><?= e($article['author']) ?></strong></div>
    <?php if ($user && $user['role'] === 'moderator'): ?>
        <div class="actions">
            <?php if ($article['author_role'] === 'user' && !$article['author_banned']): ?>
                <?php moderationButton('Заблокировать', 'mod-ban', $article['user_id'], $article['author'], 'article', $article['id']); ?>
            <?php endif ?>
            <?php moderationButton('Удалить статью', 'mod-remove', $article['id'], $version['title'], 'article'); ?>
        </div>
    <?php endif ?>
</div>
<a href="<?= e(url('history', ['id' => $article['id']])) ?>">История версий</a>
<?php if ($user && $user['id'] === $article['user_id']): ?>
    <a href="<?= e(url('edit', ['id' => $article['id']])) ?>">Редактировать</a>
<?php endif ?>
</div>
