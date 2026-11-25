<h1>Регистрация</h1>
<form method="post" action="<?= e(url('register')) ?>" class="form">
    <?= csrf() ?>
    <label>Имя <input name="name" maxlength="80" required></label>
    <label>Электронная почта <input type="email" name="email" maxlength="190" required></label>
    <label>Пароль <input type="password" name="password" minlength="8" required></label>
    <label>Повтори пароль <input type="password" name="confirmation" minlength="8" required></label>
    <p>От 8 символов, хотя бы одна латинская буква и цифра.</p>
    <button>Зарегистрироваться</button>
</form>
