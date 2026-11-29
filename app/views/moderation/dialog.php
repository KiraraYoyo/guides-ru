<dialog class="moderation-dialog" id="moderation-dialog">
    <h2></h2>
    <p></p>
    <form method="post" class="form">
        <?= csrf() ?>
        <input type="hidden" name="id">
        <input type="hidden" name="from">
        <input type="hidden" name="article_id">
        <input type="hidden" name="q">
        <label>Причина <textarea name="reason" rows="4" minlength="3" maxlength="500" required autofocus></textarea></label>
        <div class="actions">
            <button type="submit">Подтвердить</button>
            <button type="button" id="cancel-moderation">Отмена</button>
        </div>
    </form>
</dialog>
