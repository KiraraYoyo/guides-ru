<a href="<?= e(url('game', ['id' => $article['game_id']])) ?>"><?= e($article['game']) ?></a>
<h1><?= e($article['title']) ?></h1>
<p class="meta"><?= $article['kind'] === 'guide' ? 'Гайд' : 'Прохождение' ?></p>
<p><?= nl2br(e($article['body'])) ?></p>
<div class="article__footer">Автор <?= e($article['author']) ?></div>
<?php if ($user && $user['id'] === $article['user_id']): ?>
    <a href="<?= e(url('edit', ['id' => $article['id']])) ?>">Редактировать</a>
<?php endif ?>
