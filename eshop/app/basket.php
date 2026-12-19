<?php
$total = 0;
$n = 0;
?>
<p>Вернуться в <a href='/catalog'>каталог</a></p>
<h1>Ваша корзина</h1>
<table>
<tr>
	<th>N п/п</th>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>Количество</th>
	<th>Удалить</th>
</tr>
<?php foreach (Eshop::getItemsFromBasket() as $book): ?>
<?php $n++; $total += $book->price * $book->quantity; ?>
<tr>
	<td><?= $n ?></td>
	<td><?= h($book->title) ?></td>
	<td><?= h($book->author) ?></td>
	<td><?= h($book->pubyear) ?></td>
	<td><?= number_format($book->price, 2, '.', ' ') ?></td>
	<td><?= $book->quantity ?></td>
	<td><a href='/remove_item_from_basket?id=<?= $book->id ?>'>Удалить</a></td>
</tr>
<?php endforeach; ?>
</table>

<?php if ($n > 0): ?>
<p>Итого: <?= number_format($total, 2, '.', ' ') ?> руб.</p>

<div style="text-align:center">
	<input type="button" value="Оформить заказ"
                      onclick="location.href='/create_order'" />
</div>
<?php else: ?>
<p>Пусто</p>
<?php endif; ?>
