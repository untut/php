<?php
$user = new User(
    Cleaner::str($_POST['login'] ?? ''),
    $_POST['password'] ?? '',
    Cleaner::str($_POST['email'] ?? '')
);

if ($user->login === '' || strlen($user->password) < 4
    || !filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
    echo "<p>Заполните все поля (пароль минимум 4 символа)</p>";
} elseif (Eshop::userAdd($user)) {
    header('Location: /admin');
    exit;
} else {
    echo "<p>Не удалось создать пользователя</p>";
}
echo "<p><a href='/admin/create_user'>Назад к форме</a></p>";
