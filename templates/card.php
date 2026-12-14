<article class="card">
    <a href="product.php?id=<?= (int) $product['id'] ?>"><img src="assets/images/<?= escape($product['image']) ?>"
            alt="Illustratie van <?= escape($product['name']) ?>"></a>
    <div class="card-body"><small><?= escape($product['category']) ?></small>
        <h3><?= escape($product['name']) ?></h3>
        <p><?= price($product['price']) ?></p><a class="button outline"
            href="product.php?id=<?= (int) $product['id'] ?>">Bekijk product</a>
    </div>
</article>