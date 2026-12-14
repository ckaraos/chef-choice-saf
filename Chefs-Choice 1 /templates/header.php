
<?php

// ==========================================
// Chef's Choice - Header en navigatie
// ==========================================


// Benodigde webshopfuncties ophalen
require_once __DIR__ . '/../src/shop.php';

?>

<!DOCTYPE html>

<html lang="nl">

<head>

    <!-- =====================================
         1. Pagina-instellingen
         ===================================== -->

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">


    <!-- Dynamische paginatitel -->
    <title><?= escape($title) ?> | Chef's Choice</title>


    <!-- CSS-bestand koppelen -->
    <link rel="stylesheet" href="css/style.css">


    <!-- JavaScript-bestand koppelen -->
    <script src="js/main.js" defer></script>

</head>

<body>

    <!-- =====================================
         2. Header en merknaam
         ===================================== -->

    <header>

        <!-- Merknaam met link naar de homepage -->
        <a class="brand" href="index.php">
            Chef’s <span>Choice</span>
        </a>


        <!-- =====================================
             3. Hoofdnavigatie
             ===================================== -->

        <nav aria-label="Hoofdnavigatie">

            <!-- Homepage -->
            <a href="index.php">Home</a>


            <!-- Productoverzicht -->
            <a href="products.php">Assortiment</a>


            <!-- Chef's Corner -->
            <a href="index.php#corner">Chef’s Corner</a>


            <!-- Winkelwagen met aantal producten -->
            <a href="cart.php">
                Winkelwagen (<?= array_sum($_SESSION['cart'] ?? []) ?>)
            </a>


            <!-- Cadeaubonnen -->
            <a href="gift-card.php">Cadeaubon</a>


            <!-- Gebruikersaccount -->
            <a href="account.php">Account</a>


            <!-- =====================================
                 4. Navigatie voor beheerders
                 ===================================== -->

            <?php if ((user()['role'] ?? '') === 'admin'): ?>

                <a href="admin.php">Beheer</a>

            <?php endif; ?>

        </nav>

    </header>


    <!-- =====================================
         5. Hoofdinhoud van de pagina
         ===================================== -->

    <main>
