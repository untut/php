<?php
session_start();
$message = '';

if (isset($_POST['code'])) {
    $answer = strtoupper(trim($_POST['code']));
    if (isset($_SESSION['captcha']) && $answer == $_SESSION['captcha']) {
        $message = 'Код введён корректно';
    } else {
        $message = 'Код введён некорректно';
    }
    unset($_SESSION['captcha']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>CAPTCHA</title>
</head>
<body>
    <h1>Проверка CAPTCHA</h1>
    <?php if ($message != ''): ?>
        <p><b><?= htmlspecialchars($message) ?></b></p>
    <?php endif; ?>
    <form action="index.php" method="post">
        <p><img src="captcha.php?<?= rand() ?>" alt="captcha"></p>
        <p>Введите символы с картинки:</p>
        <p><input type="text" name="code" size="10" maxlength="10" autocomplete="off"></p>
        <p><input type="submit" value="Проверить"></p>
    </form>
</body>
</html>
