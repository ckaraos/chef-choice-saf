
<?php

// ==========================================
// Chef's Choice - Bestelbevestiging
// ==========================================


// Benodigde functies ophalen
require_once __DIR__ . '/../src/shop.php';


// Paginatitel instellen
$title = 'Bedankt';


// Header toevoegen
require __DIR__ . '/../templates/header.php';

?>


<!-- Bestelbevestigingspagina -->
<section class="section">

    <h1>Bedankt voor je bestelling</h1>


    <!-- Controleren of er een recente bestelling is -->
    <p>

        <?= isset($_SESSION['last_order'])
            ? 'Testbestelling #' . (int) $_SESSION['last_order'] . ' is opgeslagen.'
            : 'Geen recente bestelling.'
        ?>

    </p>


    <!-- Terugkeren naar het productoverzicht -->
    <a class="button" href="products.php">
        Verder winkelen
    </a>

</section>


<?php

// Footer toevoegen
require __DIR__ . '/../templates/footer.php';

?>
