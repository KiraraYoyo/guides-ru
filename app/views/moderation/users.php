<h1>Пользователи</h1>
<?php require __DIR__.'/nav.php'; ?>
<div class="list">
    <?php foreach ($accounts as $account): ?>
        <div class="list__item">
            <strong><?= e($account['name']) ?></strong>
            <p class="meta"><?= e($account['email']) ?> · <?= $account['banned'] ? 'Заблокирован' : 'Активен' ?></p>
            <?php moderationButton(
                $account['banned'] ? 'Снять блокировку' : 'Заблокировать',
                'mod-ban', $account['id'], $account['name'], $account['banned'] ? 'unban' : '',
            ); ?>
        </div>
    <?php endforeach ?>
</div>
