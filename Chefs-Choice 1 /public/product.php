
<?php

// ==========================================
// Chef's Choice - Productdetailpagina
// ==========================================


// Benodigde functies ophalen
require_once __DIR__ . '/../src/shop.php';


// Product-ID ophalen en controleren
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);


// Standaardwaarden instellen
$product = null;
$error = false;


// ==========================================
// 1. Productgegevens ophalen
// ==========================================

try {

    // Controleren of het product-ID geldig is
    if ($id && $id > 0) {

        $product = getProduct(database(), $id);

    }


    // HTTP-statuscode instellen als het product niet bestaat
    if (!$product) {

        http_response_code(404);

    }

} catch (PDOException $exception) {

    // Databasefout afhandelen
    $error = true;

    http_response_code(503);

}


// Paginatitel instellen
$title = $product['name'] ?? 'Product';


// Header toevoegen
require __DIR__ . '/../templates/header.php';

?>


<!-- =====================================
     2. Productinformatie weergeven
     ===================================== -->

<section class="section">

    <!-- Terug naar het productoverzicht -->
    <a href="products.php">
        ← Terug naar assortiment
    </a>


    <?php if ($product): ?>

        <div class="detail">

            <!-- Productafbeelding -->
            <img
                src="assets/images/<?= escape($product['image']) ?>"
                alt="Illustratie van <?= escape($product['name']) ?>"
            >


            <div>

                <!-- Productcategorie -->
                <small>
                    <?= escape($product['category']) ?>
                </small>


                <!-- Productnaam -->
                <h1>
                    <?= escape($product['name']) ?>
                </h1>


                <!-- Productprijs -->
                <p class="price">
                    <?= price($product['price']) ?>
                </p>


                <!-- Productbeschrijving -->
                <p>
                    <?= escape($product['description']) ?>
                </p>


                <!-- Beschikbare voorraad -->
                <p>
                    <?= (int) $product['stock'] > 0
                        ? 'Op voorraad: ' . (int) $product['stock']
                        : 'Uitverkocht'
                    ?>
                </p>


                <!-- =====================================
                     3. Product toevoegen aan winkelwagen
                     ===================================== -->

                <?php if ($product['stock'] > 0): ?>

                    <form method="post" action="cart.php">

                        <?php csrfField(); ?>


                        <!-- Product-ID meesturen -->
                        <input
                            type="hidden"
                            name="id"
                            value="<?= (int) $product['id'] ?>"
                        >


                        <!-- Gewenst aantal selecteren -->
                        <label>
                            Aantal

                            <input
                                type="number"
                                name="quantity"
                                min="1"
                                max="<?= (int) $product['stock'] ?>"
                                value="1"
                                required
                            >
                        </label>


                        <!-- Toevoegen aan winkelwagen -->
                        <button
                            class="button"
                            name="action"
                            value="add"
                        >
                            In winkelwagen
                        </button>

                    </form>

                <?php endif; ?>

            </div>

        </div>


    <?php else: ?>

        <!-- Foutmelding weergeven -->
        <h1>
            <?= $error
                ? 'Database niet beschikbaar'
                : 'Product niet gevonden'
            ?>
        </h1>

    <?php endif; ?>

</section>


<?php if ($product): ?>

    <section class="section">

        <!-- =====================================
             4. Productreviews ophalen
             ===================================== -->

        <h2>Reviews</h2>

        <?php

        // Verbinding maken met de database
        $db = database();


        // Reviews en bijbehorende gebruikersnamen ophalen
        $stmt = $db->prepare(
            'SELECT r.*, u.name
             FROM reviews r
             JOIN users u ON u.id = r.user_id
             WHERE product_id = ?'
        );

        $stmt->execute([$id]);

        ?>


        <!-- Alle reviews weergeven -->
        <?php foreach ($stmt as $review): ?>

            <p>
                <?= escape($review['name']) ?>
                ·
                <?= (int) $review['rating'] ?>/5
                —
                <?= escape($review['body']) ?>
            </p>

        <?php endforeach; ?>


        <!-- =====================================
             5. Review plaatsen
             ===================================== -->

        <form method="post" action="review.php">

            <?php csrfField(); ?>


            <!-- Product-ID meesturen -->
            <input
                type="hidden"
                name="id"
                value="<?= (int) $id ?>"
            >


            <!-- Beoordeling invoeren -->
            <label>
                Score

                <input
                    type="number"
                    name="rating"
                    min="1"
                    max="5"
                    required
                >
            </label>


            <!-- Review schrijven -->
            <label>
                Review

                <textarea
                    name="body"
                    required
                    maxlength="1000"
                ></textarea>
            </label>


            <!-- Review plaatsen -->
            <button class="button">
                Plaats review (account nodig)
            </button>

        </form>


        <!-- =====================================
             6. Receptsuggesties ophalen
             ===================================== -->

        <h2>Receptsuggesties</h2>

        <?php

        // Recepten ophalen die bij het product horen
        $stmt = $db->prepare(
            'SELECT r.*
             FROM recipes r
             JOIN product_recipes pr ON pr.recipe_id = r.id
             WHERE pr.product_id = ?'
        );

        $stmt->execute([$id]);

        ?>


        <!-- Alle bijbehorende recepten weergeven -->
        <?php foreach ($stmt as $recipe): ?>

            <!-- Receptnaam -->
            <h3>
                <?= escape($recipe['title']) ?>
            </h3>


            <!-- Receptbeschrijving -->
            <p>
                <?= escape($recipe['body']) ?>
            </p>

        <?php endforeach; ?>

    </section>

<?php endif; ?>


<?php

// Footer toevoegen
require __DIR__ . '/../templates/footer.php';

?>
