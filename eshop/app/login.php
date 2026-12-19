<?php
$user = new User(Cleaner::str($_POST['login'] ?? ''), $_POST['password'] ?? '');
$fromDb = Eshop::userGet($user);

if ($fromDb && password_verify($user->password, $fromDb->password)) {
    Eshop::logIn($fromDb);
    header('Location: /admin');
    exit;
}
echo "<p>Неверный логин или пароль</p>";
echo "<p><a href='/enter'>Попробовать снова</a></p>";
