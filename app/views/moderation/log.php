<h1>Журнал модерации</h1>
<?php require __DIR__.'/nav.php'; ?>
<div class="list">
    <?php foreach ($entries as $entry): ?>
        <div class="list__item">
            <strong><?= e($entry['action']) ?> · <?= e($entry['target']) ?></strong>
            <p><?= e($entry['reason']) ?></p>
            <p class="meta"><?= e($entry['moderator']) ?> · <?= e($entry['created_at']) ?></p>
        </div>
    <?php endforeach ?>
    <?php if (!$entries): ?><p>Журнал пока пуст.</p><?php endif ?>
</div>
