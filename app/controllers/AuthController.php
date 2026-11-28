<?php

function loginForm(): void
{
    view('auth/login', ['title' => 'Вход']);
}

function login(): void
{
    $email = mb_strtolower(trim(value($_POST, 'email')));
    $password = value($_POST, 'password');
    $user = userByEmail($email);

    if (!$user || $user['banned'] || !password_verify($password, $user['password'])) {
        flashRedirect('Проверьте адрес и пароль.', 'login');
    }

    signIn((int) $user['id']);
}

function registerForm(): void
{
    view('auth/register', ['title' => 'Регистрация']);
}

function register(): void
{
    $name = trim(value($_POST, 'name'));
    $email = mb_strtolower(trim(value($_POST, 'email')));
    $password = value($_POST, 'password');

    if ($name === '' || mb_strlen($name) > 80 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        flashRedirect('Введите имя и действительный адрес.', 'register');
    }
    if (mb_strlen($password) < 8 || mb_strlen($password) > 256
        || !preg_match('/[a-z]/i', $password) || !preg_match('/[0-9]/', $password)) {
        flashRedirect('В пароле нужно от 8 символов, латинская буква и цифра.', 'register');
    }
    if ($password !== value($_POST, 'confirmation')) {
        flashRedirect('Пароли не совпадают.', 'register');
    }

    try {
        $id = createUser($name, $email, $password);
    } catch (PDOException $problem) {
        if ($problem->getCode() !== '23000') {
            throw $problem;
        }
        flashRedirect('Этот адрес уже занят.', 'register');
    }
    signIn($id);
}

function logout(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
    redirect('home');
}

function signIn(int $id): never
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $id;
    redirect('home');
}
