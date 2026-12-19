<h1>Каталог товаров</h1>
<p class='admin'><a href='/admin'>админка</a></p>
<p>Товаров в <a href='/basket'>корзине</a>: <?= Eshop::countItemsInBasket() ?></p>
<table>
<tr>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>В корзину</th>
</tr>
<?php foreach (Eshop::getItemsFromCatalog() as $book): ?>
<tr>
	<td><?= h($book->title) ?></td>
	<td><?= h($book->author) ?></td>
	<td><?= h($book->pubyear) ?></td>
	<td><?= number_format($book->price, 2, '.', ' ') ?></td>
	<td><a href='/add_item_to_basket?id=<?= $book->id ?>'>В корзину</a></td>
</tr>
<?php endforeach; ?>
</table>
