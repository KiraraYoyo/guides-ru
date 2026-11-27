<h1>Игры</h1>
<form class="search">
    <input type="hidden" name="page" value="games">
    <label>Название <input name="q" value="<?= e($search) ?>" maxlength="120"></label>
    <button>Найти</button>
</form>
<div class="list">
    <?php foreach ($games as $game): ?>
        <div class="list__item">
            <a href="<?= e(url('game', ['id' => $game['id']])) ?>"><?= e($game['name']) ?></a>
            <p><?= e($game['description']) ?></p>
        </div>
    <?php endforeach ?>
    <?php if (!$games): ?><p>Игры не найдены.</p><?php endif ?>
</div>
