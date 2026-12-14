<?php
require_once __DIR__ . '/../src/shop.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$product = null;
$error = false;
try {
    if ($id && $id > 0) { $product = getProduct(database(), $id); }
    if (!$product) { http_response_code(404); }
} catch (PDOException $exception) {
    $error = true;
    http_response_code(503);
}
$title = $product['name'] ?? 'Product';
require __DIR__ . '/../templates/header.php';
?>
<section class="section"><a href="products.php">← Terug naar assortiment</a>
<?php if ($product): ?><div class="detail"><img src="assets/images/<?= escape($product['image']) ?>" alt="Illustratie van <?= escape($product['name']) ?>"><div><small><?= escape($product['category']) ?></small><h1><?= escape($product['name']) ?></h1><p class="price"><?= price($product['price']) ?></p><p><?= escape($product['description']) ?></p><p><?= (int) $product['stock'] > 0 ? 'Op voorraad: ' . (int) $product['stock'] : 'Uitverkocht' ?></p><?php if ($product['stock'] > 0): ?><form method="post" action="cart.php"><?php csrfField(); ?><input type="hidden" name="id" value="<?= (int)$product['id'] ?>"><label>Aantal<input type="number" name="quantity" min="1" max="<?= (int)$product['stock'] ?>" value="1" required></label><button class="button" name="action" value="add">In winkelwagen</button></form><?php endif; ?></div></div><?php else: ?><h1><?= $error ? 'Database niet beschikbaar' : 'Product niet gevonden' ?></h1><?php endif; ?></section>
<?php if ($product): ?><section class="section"><h2>Reviews</h2><?php $db = database(); $stmt=$db->prepare('SELECT r.*,u.name FROM reviews r JOIN users u ON u.id=r.user_id WHERE product_id=?'); $stmt->execute([$id]); foreach($stmt as $review): ?><p><?= escape($review['name']) ?> · <?= (int)$review['rating'] ?>/5 — <?= escape($review['body']) ?></p><?php endforeach; ?><form method="post" action="review.php"><?php csrfField(); ?><input type="hidden" name="id" value="<?= (int)$id ?>"><label>Score<input type="number" name="rating" min="1" max="5" required></label><label>Review<textarea name="body" required maxlength="1000"></textarea></label><button class="button">Plaats review (account nodig)</button></form><h2>Receptsuggesties</h2><?php $stmt=$db->prepare('SELECT r.* FROM recipes r JOIN product_recipes pr ON pr.recipe_id=r.id WHERE pr.product_id=?'); $stmt->execute([$id]); foreach($stmt as $recipe): ?><h3><?= escape($recipe['title']) ?></h3><p><?= escape($recipe['body']) ?></p><?php endforeach; ?></section><?php endif; ?>
<?php require __DIR__ . '/../templates/footer.php'; ?>
