
<?php

// ==========================================
// Chef's Choice - Cadeaubon ontwerpen
// ==========================================


// Benodigde functies ophalen
require_once __DIR__ . '/../src/shop.php';


// Cadeaubon standaard leeg instellen
$gift = null;


// ==========================================
// 1. Cadeaubonformulier verwerken
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Formulier controleren op veiligheid
    verifyPost();


    // Ingevoerde gegevens ophalen
    $recipient = trim($_POST['recipient'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $amount = (int) ($_POST['amount'] ?? 0);


    // Ingevoerde gegevens controleren
    if (
        $recipient &&
        strlen($recipient) <= 100 &&
        strlen($message) <= 250 &&
        in_array($amount, [25, 50, 100], true)
    ) {

        // Cadeaubon opslaan in de database
        database()->prepare(
            'INSERT INTO gift_cards (
                user_id,
                recipient,
                message,
                amount
            )
            VALUES (?, ?, ?, ?)'
        )->execute([
            user()['id'] ?? null,
            $recipient,
            $message,
            $amount
        ]);


        // Gegevens bewaren voor het cadeaubonontwerp
        $gift = [
            $recipient,
            $message,
            $amount
        ];

    }

}


// Paginatitel instellen
$title = 'Cadeaubon';


// Header toevoegen
require __DIR__ . '/../templates/header.php';

?>


<!-- Cadeaubonpagina -->
<section class="section">

    <h1>Ontwerp een cadeaubon</h1>


    <!-- Melding over de testomgeving -->
    <p>
        Demo-ontwerp, geen betaalde of inwisselbare bon.
    </p>


    <!-- =====================================
         2. Cadeaubonformulier
         ===================================== -->

    <form class="stack" method="post">

        <?php csrfField(); ?>


        <!-- Naam van de ontvanger -->
        <label>
            Voor

            <input
                name="recipient"
                maxlength="100"
                required
            >
        </label>


        <!-- Persoonlijk bericht -->
        <label>
            Bericht

            <textarea
                name="message"
                maxlength="250"
            ></textarea>
        </label>


        <!-- Bedrag van de cadeaubon -->
        <label>
            Bedrag

            <select name="amount">

                <option>25</option>
                <option>50</option>
                <option>100</option>

            </select>

        </label>


        <!-- Cadeaubon aanmaken -->
        <button class="button">
            Maak ontwerp
        </button>

    </form>


    <!-- =====================================
         3. Cadeaubonontwerp weergeven
         ===================================== -->

    <?php if ($gift): ?>

        <div class="hero">

            <div>

                <!-- Naam van de webshop -->
                <h2>Chef’s Choice</h2>


                <!-- Naam van de ontvanger -->
                <h3>
                    Voor <?= escape($gift[0]) ?>
                </h3>


                <!-- Persoonlijk bericht -->
                <p>
                    <?= escape($gift[1]) ?>
                </p>


                <!-- Waarde van de cadeaubon -->
                <strong>
                    <?= price($gift[2]) ?>
                </strong>

            </div>

        </div>

    <?php endif; ?>

</section>


<?php

// Footer toevoegen
require __DIR__ . '/../templates/footer.php';

?>
