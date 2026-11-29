<h1>Уведомления</h1>
<div class="list">
    <?php foreach ($notifications as $notice): ?>
        <div class="list__item">
            <a href="<?= e(url('article', ['id' => $notice['article_id']])) ?>"><?= e($notice['title']) ?></a>
            <p class="meta"><?= e($notice['game']) ?> · <?= e($notice['created_at']) ?></p>
            <?php if (!$notice['seen']): ?>
                <form method="post" action="<?= e(url('notification-read')) ?>">
                    <?= csrf() ?>
                    <input type="hidden" name="id" value="<?= e($notice['id']) ?>">
                    <button>Отметить прочитанным</button>
                </form>
            <?php endif ?>
        </div>
    <?php endforeach ?>
    <?php if (!$notifications): ?><p>Уведомлений пока нет.</p><?php endif ?>
</div>
