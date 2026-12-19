<h1>Поступившие заказы:</h1>
<a href='/admin'>Назад в админку</a>
<hr>
<?php foreach (Eshop::getOrders() as $order): ?>
<?php $total = 0; $n = 0; ?>
<h2>Заказ номер: <?= h($order->id) ?></h2>
<p><b>Заказчик</b>: <?= h($order->customer) ?></p>
<p><b>Email</b>: <?= h($order->email) ?></p>
<p><b>Телефон</b>: <?= h($order->phone) ?></p>
<p><b>Адрес доставки</b>: <?= h($order->address) ?></p>
<p><b>Дата размещения заказа</b>: <?= h($order->created) ?></p>

<h3>Купленные товары:</h3>
<table>
<tr>
	<th>N п/п</th>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>Количество</th>
</tr>
<?php foreach ($order->items as $book): ?>
<?php $n++; $total += $book->price * $book->quantity; ?>
<tr>
	<td><?= $n ?></td>
	<td><?= h($book->title) ?></td>
	<td><?= h($book->author) ?></td>
	<td><?= h($book->pubyear) ?></td>
	<td><?= number_format($book->price, 2, '.', ' ') ?></td>
	<td><?= $book->quantity ?></td>
</tr>
<?php endforeach; ?>
</table>
<p>Всего товаров в заказе на сумму: <?= number_format($total, 2, '.', ' ') ?> руб.</p>
<hr>
<?php endforeach; ?>
