<?php
$title   = Cleaner::str($_POST['title'] ?? '');
$author  = Cleaner::str($_POST['author'] ?? '');
$pubyear = Cleaner::uint($_POST['pubyear'] ?? 0);
$price   = (float) str_replace(',', '.', Cleaner::str($_POST['price'] ?? '0'));

if ($title !== '' && $author !== '' && $pubyear > 0 && $price > 0) {
    $book = new Book($title, $author, $price, $pubyear);
    if (Eshop::addItemToCatalog($book)) {
        header('Location: /admin/add_item_to_catalog');
        exit;
    }
    echo "<p>Не удалось добавить</p>";
} else {
    echo "<p>Заполните все поля правильно</p>";
}
echo "<p><a href='/admin/add_item_to_catalog'>Назад к форме</a></p>";
