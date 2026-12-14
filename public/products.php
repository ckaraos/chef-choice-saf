<?php
require_once __DIR__ . '/../src/products.php';
$title = 'Assortiment';
$search = is_string($_GET['q'] ?? '') ? trim($_GET['q'] ?? '') : '';
$category = max(0, (int) ($_GET['category'] ?? 0));
$error = false;
try {
    $db = database();
    $products = getProducts($db, $search, $category);
    $categories = $db->query('SELECT * FROM categories ORDER BY id')->fetchAll();
} catch (PDOException $exception) {
    $error = true;
    $products = $categories = [];
    http_response_code(503);
}
require __DIR__ . '/../templates/header.php';
?>
<section class="section"><small>DE COLLECTIE</small>
    <h1>Ons assortiment</h1>
    <form class="filters" method="get"><label>Zoeken <input name="q" value="<?= escape($search) ?>"
                placeholder="Zoek een product"></label><label>Categorie <select name="category">
                <option value="0">Alle categorieën</option><?php foreach ($categories as $item): ?>
                    <option value="<?= (int) $item['id'] ?>" <?= $category === (int) $item['id'] ? 'selected' : '' ?>>
                        <?= escape($item['name']) ?></option><?php endforeach; ?>
            </select></label><button class="button">Zoeken</button><a href="products.php">Wissen</a></form>
    <?php if ($error): ?>
        <p role="alert">Database niet beschikbaar. Controleer de installatie.</p><?php else: ?>
        <p><?= count($products) ?> producten gevonden</p><?php if (!$products): ?>
            <p>Geen producten gevonden.</p><?php endif; ?>
        <div class="grid"><?php foreach ($products as $product) {
            require __DIR__ . '/../templates/card.php';
        } ?></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../templates/footer.php'; ?>