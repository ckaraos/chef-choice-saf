<?php
require_once __DIR__ . '/../src/products.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$product = null;
$error = false;
try {
    if ($id && $id > 0) {
        $product = getProduct(database(), $id);
    }
    if (!$product) {
        http_response_code(404);
    }
} catch (PDOException $exception) {
    $error = true;
    http_response_code(503);
}
$title = $product['name'] ?? 'Product';
require __DIR__ . '/../templates/header.php';
?>
<section class="section"><a href="products.php">← Terug naar assortiment</a>
<?php if ($product): ?><div class="detail"><img src="assets/images/<?= escape($product['image']) ?>" alt="Illustratie van <?= escape($product['name']) ?>"><div><small><?= escape($product['category']) ?></small><h1><?= escape($product['name']) ?></h1><p class="price"><?= price($product['price']) ?></p><p><?= escape($product['description']) ?></p><p><?= (int) $product['stock'] > 0 ? 'Op voorraad: ' . (int) $product['stock'] : 'Uitverkocht' ?></p><p class="notice">Bestellen wordt toegevoegd in sprint 4.</p></div></div><?php else: ?><h1><?= $error ? 'Database niet beschikbaar' : 'Product niet gevonden' ?></h1><?php endif; ?></section>
<?php require __DIR__ . '/../templates/footer.php'; ?>
