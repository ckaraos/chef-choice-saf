<?php
require_once __DIR__ . '/../src/shop.php';
$db = database();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyPost();
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'discount') $_SESSION['discount'] = strtoupper(trim($_POST['code'] ?? ''));
    elseif ($action === 'remove') unset($_SESSION['cart'][$id]);
    elseif (in_array($action, ['add','update'], true) && ($product = getProduct($db,$id))) {
        $quantity = max(1,(int) ($_POST['quantity'] ?? 1));
        if ($action === 'add') $quantity += $_SESSION['cart'][$id] ?? 0;
        if ($product['stock'] > 0) $_SESSION['cart'][$id] = min($quantity,(int)$product['stock']);
    }
    redirect('cart.php');
}
$rows = cartRows($db); $code = $_SESSION['discount'] ?? ''; $total = totals($db,$rows,$code,user()['email'] ?? '');
$title = 'Winkelwagen'; require __DIR__ . '/../templates/header.php'; ?>
<section class="section"><h1>Winkelwagen</h1><?php if (!$rows): ?><p>Je winkelwagen is leeg.</p><a class="button" href="products.php">Shop producten</a><?php else: ?>
<?php foreach ($rows as $row): ?><article class="cart-row"><img src="assets/images/<?= escape($row['image']) ?>" alt=""><div><h3><?= escape($row['name']) ?></h3><p><?= price($row['price']) ?> per stuk</p></div><form method="post"><?php csrfField(); ?><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><label>Aantal<input type="number" name="quantity" min="1" max="<?= max(1,(int)$row['stock']) ?>" value="<?= (int)$row['quantity'] ?>"></label><button name="action" value="update">Bijwerken</button><button name="action" value="remove" formnovalidate>Verwijderen</button></form></article><?php endforeach; ?>
<form method="post" class="filters"><?php csrfField(); ?><label>Kortingscode<input name="code" value="<?= escape($code) ?>"></label><button class="button" name="action" value="discount">Toepassen</button></form><?php if ($code): ?><p role="status"><?= $total['valid'] ? 'Code toegepast (definitieve controle bij bestellen).' : 'Code ongeldig of niet beschikbaar.' ?></p><?php endif; ?><?php summary($total); ?><a class="button" href="checkout.php">Naar afrekenen</a><?php endif; ?></section><?php require __DIR__ . '/../templates/footer.php'; ?>
