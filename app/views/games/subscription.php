<form method="post" action="<?= e(url('subscription')) ?>" class="actions">
    <?= csrf() ?>
    <input type="hidden" name="game" value="<?= e($game['id']) ?>">
    <?php if ($follow): ?>
        <button name="action" value="<?= $follow['bell'] ? 'bell-off' : 'bell-on' ?>">
            <?= $follow['bell'] ? 'Выключить колокольчик' : 'Включить колокольчик' ?>
        </button>
        <button name="action" value="unfollow">Отписаться</button>
    <?php else: ?>
        <button name="action" value="follow">Подписаться</button>
    <?php endif ?>
</form>
