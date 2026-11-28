<a href="<?= e(url('game', ['id' => $article['game_id']])) ?>"><?= e($article['game']) ?></a>
<h1><?= e($version['title']) ?></h1>
<p class="meta"><?= $article['kind'] === 'guide' ? 'Гайд' : 'Прохождение' ?> · Версия <?= e($version['number']) ?></p>
<p><?= nl2br(e($version['body'])) ?></p>
<div class="article__footer">Автор <?= e($article['author']) ?></div>
<a href="<?= e(url('history', ['id' => $article['id']])) ?>">История версий</a>
<?php if ($user && $user['id'] === $article['user_id']): ?>
    <a href="<?= e(url('edit', ['id' => $article['id']])) ?>">Редактировать</a>
<?php endif ?>
