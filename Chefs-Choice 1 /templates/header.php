<?php require_once __DIR__ . "/../src/shop.php"; ?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($title) ?> | Chef's Choice</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/main.js" defer></script>
</head>
<body>
<header><a class="brand" href="index.php">Chef’s <span>Choice</span></a><nav aria-label="Hoofdnavigatie"><a href="index.php">Home</a><a href="products.php">Assortiment</a><a href="index.php#corner">Chef’s Corner</a><a href="cart.php">Winkelwagen (<?= array_sum($_SESSION['cart'] ?? []) ?>)</a><a href="gift-card.php">Cadeaubon</a><a href="account.php">Account</a><?php if ((user()['role'] ?? '') === 'admin'): ?><a href="admin.php">Beheer</a><?php endif; ?></nav></header>
<main>
