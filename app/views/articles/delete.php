<h1>Удалить статью?</h1>
<p>«<?= e($version['title']) ?>» исчезнет со страницы игры и из списка статей.</p>
<form method="post" action="<?= e(url('delete')) ?>" class="actions">
    <?= csrf() ?>
    <input type="hidden" name="id" value="<?= e($article['id']) ?>">
    <button>Удалить статью</button>
    <a href="<?= e($cancel) ?>">Отмена</a>
</form>
