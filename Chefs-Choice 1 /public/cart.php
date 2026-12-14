
<?php

// ==========================================
// Chef's Choice - Winkelwagen
// ==========================================


// Benodigde functies ophalen
require_once __DIR__ . '/../src/shop.php';


// Verbinding maken met de database
$db = database();


// ==========================================
// 1. Winkelwagenacties verwerken
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Formulier controleren op veiligheid
    verifyPost();

    // Product-ID en actie ophalen
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';


    // Kortingscode toepassen
    if ($action === 'discount') {

        $_SESSION['discount'] = strtoupper(
            trim($_POST['code'] ?? '')
        );

    }


    // Product verwijderen uit de winkelwagen
    elseif ($action === 'remove') {

        unset($_SESSION['cart'][$id]);

    }


    // Product toevoegen of aantal wijzigen
    elseif (
        in_array($action, ['add', 'update'], true) &&
        ($product = getProduct($db, $id))
    ) {

        // Aantal ophalen, minimaal één product
        $quantity = max(
            1,
            (int) ($_POST['quantity'] ?? 1)
        );


        // Aantal verhogen als het product al in de winkelwagen zit
        if ($action === 'add') {

            $quantity += $_SESSION['cart'][$id] ?? 0;

        }


        // Voorraad controleren
        if ($product['stock'] > 0) {

            // Voorkomen dat het aantal hoger is dan de voorraad
            $_SESSION['cart'][$id] = min(
                $quantity,
                (int) $product['stock']
            );

        }

    }


    // Terugkeren naar de winkelwagen
    redirect('cart.php');

}


// ==========================================
// 2. Winkelwagengegevens ophalen
// ==========================================


// Producten uit de winkelwagen ophalen
$rows = cartRows($db);


// Opgeslagen kortingscode ophalen
$code = $_SESSION['discount'] ?? '';


// Subtotaal, korting en totaalprijs berekenen
$total = totals(
    $db,
    $rows,
    $code,
    user()['email'] ?? ''
);


// Paginatitel instellen
$title = 'Winkelwagen';


// Header toevoegen
require __DIR__ . '/../templates/header.php';

?>


<!-- Winkelwagenpagina -->
<section class="section">

    <h1>Winkelwagen</h1>


    <!-- =====================================
         3. Lege winkelwagen
         ===================================== -->

    <?php if (!$rows): ?>

        <p>Je winkelwagen is leeg.</p>

        <a class="button" href="products.php">
            Shop producten
        </a>


    <?php else: ?>


        <!-- =====================================
             4. Producten weergeven
             ===================================== -->

        <?php foreach ($rows as $row): ?>

            <article class="cart-row">

                <!-- Productafbeelding -->
                <img
                    src="assets/images/<?= escape($row['image']) ?>"
                    alt=""
                >


                <!-- Productinformatie -->
                <div>

                    <h3>
                        <?= escape($row['name']) ?>
                    </h3>

                    <p>
                        <?= price($row['price']) ?> per stuk
                    </p>

                </div>


                <!-- Productaantal wijzigen of product verwijderen -->
                <form method="post">

                    <?php csrfField(); ?>


                    <!-- Product-ID -->
                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int) $row['id'] ?>"
                    >


                    <!-- Aantal producten -->
                    <label>
                        Aantal

                        <input
                            type="number"
                            name="quantity"
                            min="1"
                            max="<?= max(1, (int) $row['stock']) ?>"
                            value="<?= (int) $row['quantity'] ?>"
                        >
                    </label>


                    <!-- Aantal bijwerken -->
                    <button
                        name="action"
                        value="update"
                    >
                        Bijwerken
                    </button>


                    <!-- Product verwijderen -->
                    <button
                        name="action"
                        value="remove"
                        formnovalidate
                    >
                        Verwijderen
                    </button>

                </form>

            </article>

        <?php endforeach; ?>


        <!-- =====================================
             5. Kortingscode toepassen
             ===================================== -->

        <form method="post" class="filters">

            <?php csrfField(); ?>


            <!-- Kortingscode invoeren -->
            <label>
                Kortingscode

                <input
                    name="code"
                    value="<?= escape($code) ?>"
                >
            </label>


            <!-- Kortingscode toepassen -->
            <button
                class="button"
                name="action"
                value="discount"
            >
                Toepassen
            </button>

        </form>


        <!-- Resultaat van de kortingscode weergeven -->
        <?php if ($code): ?>

            <p role="status">

                <?= $total['valid']
                    ? 'Code toegepast (definitieve controle bij bestellen).'
                    : 'Code ongeldig of niet beschikbaar.'
                ?>

            </p>

        <?php endif; ?>


        <!-- =====================================
             6. Prijsoverzicht en afrekenen
             ===================================== -->


        <!-- Subtotaal, korting en totaalprijs weergeven -->
        <?php summary($total); ?>


        <!-- Naar de afrekenpagina -->
        <a class="button" href="checkout.php">
            Naar afrekenen
        </a>

    <?php endif; ?>

</section>


<?php

// Footer toevoegen
require __DIR__ . '/../templates/footer.php';

?>
