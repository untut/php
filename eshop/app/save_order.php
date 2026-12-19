<?php
$order = new Order(
    Cleaner::str($_POST['customer'] ?? ''),
    Cleaner::str($_POST['email'] ?? ''),
    Cleaner::str($_POST['phone'] ?? ''),
    Cleaner::str($_POST['address'] ?? '')
);

if ($order->customer === '' || $order->phone === '' || $order->address === ''
    || !filter_var($order->email, FILTER_VALIDATE_EMAIL)) {
    echo "<p>Заполните все поля</p>";
    echo "<p><a href='/create_order'>Назад к оформлению</a></p>";
} elseif (Eshop::saveOrder($order)) {
    echo "<h1>Спасибо за заказ</h1>";
    echo "<p>Ваш заказ принят. Номер заказа: " . h($order->id) . "</p>";
    echo "<p><a href='/catalog'>Назад в каталог</a></p>";
} else {
    echo "<p>Не удалось сохранить заказ</p>";
    echo "<p><a href='/catalog'>Назад в каталог</a></p>";
}
