<h1><?= e($title) ?></h1>
<ul>
    <?php foreach ($notes as $note): ?>
        <li><?= e($note['text']) ?></li>
    <?php endforeach ?>
</ul>
