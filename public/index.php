
<?php

// ==========================================
// Chef's Choice - Homepage
// ==========================================


// Benodigde functies ophalen
require_once __DIR__ . '/../src/products.php';


// Paginatitel en foutstatus instellen
$title = 'Home';
$error = false;


// ==========================================
// 1. Gegevens ophalen uit de database
// ==========================================

try {

    // Verbinding maken met de database
    $db = database();


    // De eerste vier producten ophalen
    $products = array_slice(
        getProducts($db),
        0,
        4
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


<!-- =====================================
     2. Introductie van de webshop
     ===================================== -->

<section class="hero">

    <div>

        <small>
            VOOR DE PASSIE VAN HET KOKEN
        </small>

        <h1>
            Maak van koken<br>
            een kunst.
        </h1>

        <p>
            Ontdek hoogwaardige keukenartikelen voor iedere hobbykok.
        </p>


        <!-- Link naar het productoverzicht -->
        <a class="button" href="products.php">
            Ontdek het assortiment
        </a>

    </div>


    <!-- Logo van Chef's Choice -->
    <img
        src="assets/images/logo.webp"
        alt="Chef’s Choice logo"
    >

</section>


<!-- Foutmelding bij een databaseprobleem -->
<?php if ($error): ?>

    <p role="alert" class="notice">
        Database niet beschikbaar. Controleer XAMPP en importeer de SQL-bestanden.
    </p>

<?php endif; ?>


<!-- =====================================
     3. Productcategorieën
     ===================================== -->

<section class="section">

    <h2>Shop per categorie</h2>

    <div class="grid categories">

        <!-- Alle categorieën weergeven -->
        <?php foreach ($categories as $category): ?>

            <a href="products.php?category=<?= (int) $category['id'] ?>">

                <?= escape($category['name']) ?> →

            </a>

        <?php endforeach; ?>

    </div>

</section>


<!-- =====================================
     4. Geselecteerde producten
     ===================================== -->

<section class="section">

    <h2>Onze selectie</h2>

    <div class="grid">

        <?php

        // Voor ieder product een productkaart weergeven
        foreach ($products as $product) {

            require __DIR__ . '/../templates/card.php';

        }

        ?>

    </div>

</section>


<!-- =====================================
     5. Chef's Corner
     ===================================== -->

<section class="section corner" id="corner">

    <small>CHEF’S CORNER</small>

    <h2>
        Een goed gerecht begint met goed gereedschap.
    </h2>

    <p>
        Gebruik een scherp mes en een stevige snijplank
        voor nauwkeurig snijwerk.
    </p>


    <!-- Link naar de categorie messen -->
    <a class="button" href="products.php?category=1">
        Bekijk messen
    </a>

</section>


<?php

// Footer toevoegen
require __DIR__ . '/../templates/footer.php';

?>
