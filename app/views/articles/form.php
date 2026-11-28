<h1><?= e($title) ?></h1>
<form method="post" action="<?= e(url('save')) ?>" class="form" id="editor-form">
    <?= csrf() ?>
    <input type="hidden" name="batch" value="<?= e($batch) ?>">
    <input type="hidden" name="id" value="<?= e($article['id'] ?? '') ?>">
    <?php if (!$article): ?>
        <label>Поиск игры <input type="search" id="game-search" placeholder="Начни вводить название"></label>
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
    <label>Текст (Markdown) <textarea name="body" rows="12" maxlength="60000"><?= e($version['body'] ?? '') ?></textarea></label>
    <label>Изображение или видео <input id="editor-file" type="file" accept="image/jpeg,image/png,image/webp,video/mp4"></label>
    <div class="actions">
        <button type="submit">Сохранить черновик</button>
        <button type="button" id="preview-button">Предпросмотр</button>
    </div>
    <p class="meta" id="editor-message"></p>
</form>
<div class="markdown" id="preview" hidden></div>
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
