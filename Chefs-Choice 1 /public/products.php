
<?php

// ==========================================
// Chef's Choice - Productoverzicht
// ==========================================


// Benodigde functies ophalen
require_once __DIR__ . '/../src/products.php';


// Paginatitel instellen
$title = 'Assortiment';


// ==========================================
// 1. Zoekopdracht en categorie ophalen
// ==========================================


// Zoekopdracht ophalen en controleren
$search = is_string($_GET['q'] ?? '')
    ? trim($_GET['q'] ?? '')
    : '';


// Geselecteerde categorie ophalen
$category = max(
    0,
    (int) ($_GET['category'] ?? 0)
);


// Foutstatus standaard instellen
$error = false;


// ==========================================
// 2. Gegevens ophalen uit de database
// ==========================================

try {

    // Verbinding maken met de database
    $db = database();


    // Producten ophalen op basis van zoekopdracht en categorie
    $products = getProducts(
        $db,
        $search,
        $category
    );


    // Alle productcategorieën ophalen
    $categories = $db->query(
        'SELECT *
         FROM categories
         ORDER BY id'
    )->fetchAll();


} catch (PDOException $exception) {

    // Foutstatus instellen
    $error = true;


    // Producten en categorieën leegmaken
    $products = $categories = [];


    // HTTP-statuscode voor een onbeschikbare service
    http_response_code(503);

}


// Header toevoegen
require __DIR__ . '/../templates/header.php';

?>


<!-- Productoverzicht -->
<section class="section">

    <small>DE COLLECTIE</small>

    <h1>Ons assortiment</h1>


    <!-- =====================================
         3. Zoekformulier en categoriefilter
         ===================================== -->

    <form class="filters" method="get">

        <!-- Product zoeken -->
        <label>
            Zoeken

            <input
                name="q"
                value="<?= escape($search) ?>"
                placeholder="Zoek een product"
            >
        </label>


        <!-- Productcategorie selecteren -->
        <label>
            Categorie

            <select name="category">

                <option value="0">
                    Alle categorieën
                </option>


                <!-- Alle categorieën weergeven -->
                <?php foreach ($categories as $item): ?>

                    <option
                        value="<?= (int) $item['id'] ?>"
                        <?= $category === (int) $item['id'] ? 'selected' : '' ?>
                    >
                        <?= escape($item['name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </label>


        <!-- Zoekopdracht uitvoeren -->
        <button class="button">
            Zoeken
        </button>


        <!-- Zoekopdracht en filters wissen -->
        <a href="products.php">
            Wissen
        </a>

    </form>


    <!-- =====================================
         4. Zoekresultaten weergeven
         ===================================== -->

    <?php if ($error): ?>

        <!-- Foutmelding bij databaseproblemen -->
        <p role="alert">
            Database niet beschikbaar. Controleer de installatie.
        </p>

    <?php else: ?>

        <!-- Aantal gevonden producten weergeven -->
        <p>
            <?= count($products) ?> producten gevonden
        </p>


        <!-- Melding wanneer er geen producten zijn gevonden -->
        <?php if (!$products): ?>

            <p>Geen producten gevonden.</p>

        <?php endif; ?>


        <!-- =====================================
             5. Productkaarten weergeven
             ===================================== -->

        <div class="grid">

            <?php

            // Voor ieder product een productkaart weergeven
            foreach ($products as $product) {

                require __DIR__ . '/../templates/card.php';

            }

            ?>

        </div>

    <?php endif; ?>

</section>


<?php

// Footer toevoegen
require __DIR__ . '/../templates/footer.php';

?>
