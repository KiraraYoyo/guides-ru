<h1>Вход</h1>
<form method="post" action="<?= e(url('login')) ?>" class="form">
    <?= csrf() ?>
    <label>Электронная почта <input type="email" name="email" required></label>
    <label>Пароль <input type="password" name="password" required></label>
    <button>Войти</button>
</form>
