<h1><?= e($title) ?></h1>
<form method="post" action="<?= e(url('save')) ?>" class="form">
    <?= csrf() ?>
    <input type="hidden" name="id" value="<?= e($article['id'] ?? '') ?>">
    <?php if (!$article): ?>
        <label>Игра
            <select name="game_id" required>
                <option value="">Выберите игру</option>
                <?php foreach ($games as $game): ?>
                    <option value="<?= e($game['id']) ?>"><?= e($game['name']) ?></option>
                <?php endforeach ?>
            </select>
        </label>
        <label>Тип
            <select name="kind">
                <option value="guide">Гайд</option>
                <option value="walkthrough">Прохождение</option>
            </select>
        </label>
    <?php endif ?>
    <label>Заголовок <input name="title" maxlength="180" value="<?= e($version['title'] ?? '') ?>" required></label>
    <label>Текст <textarea name="body" rows="12"><?= e($version['body'] ?? '') ?></textarea></label>
    <button>Сохранить черновик</button>
</form>
<?php if ($article): ?>
    <div class="actions">
        <a href="<?= e(url('history', ['id' => $article['id']])) ?>">История версий</a>
        <a href="<?= e(url('delete', ['id' => $article['id']])) ?>">Удалить</a>
        <form method="post" action="<?= e(url('publish')) ?>">
            <?= csrf() ?>
            <input type="hidden" name="id" value="<?= e($article['id']) ?>">
            <button>Опубликовать</button>
        </form>
    </div>
<?php endif ?>
