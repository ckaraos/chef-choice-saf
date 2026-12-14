<?php
require_once __DIR__ . '/../src/products.php';
$title = 'Home';
$error = false;
try {
    $db = database();
    $products = array_slice(getProducts($db), 0, 4);
    $categories = $db->query('SELECT * FROM categories ORDER BY id')->fetchAll();
} catch (PDOException $exception) {
    $error = true;
    $products = $categories = [];
    http_response_code(503);
}
require __DIR__ . '/../templates/header.php';
?>
<section class="hero">
    <div><small>VOOR DE PASSIE VAN HET KOKEN</small>
        <h1>Maak van koken<br>een kunst.</h1>
        <p>Ontdek hoogwaardige keukenartikelen voor iedere hobbykok.</p><a class="button" href="products.php">Ontdek het
            assortiment</a>
    </div><img src="assets/images/logo.webp" alt="Chef’s Choice logo">
</section>
<?php if ($error): ?>
    <p role="alert" class="notice">Database niet beschikbaar. Controleer MAMP en importeer de SQL-bestanden.</p>
<?php endif; ?>
<section class="section">
    <h2>Shop per categorie</h2>
    <div class="grid categories"><?php foreach ($categories as $category): ?><a
                href="products.php?category=<?= (int) $category['id'] ?>"><?= escape($category['name']) ?>
                →</a><?php endforeach; ?></div>
</section>
<section class="section">
    <h2>Onze selectie</h2>
    <div class="grid"><?php foreach ($products as $product) {
        require __DIR__ . '/../templates/card.php';
    } ?></div>
</section>
<section class="section corner" id="corner"><small>CHEF’S CORNER</small>
    <h2>Een goed gerecht begint met goed gereedschap.</h2>
    <p>Gebruik een scherp mes en een stevige snijplank voor nauwkeurig snijwerk.</p><a class="button"
        href="products.php?category=1">Bekijk messen</a>
</section>
<?php require __DIR__ . '/../templates/footer.php'; ?>