
<?php

// ==========================================
// Chef's Choice - Afrekenen
// ==========================================


// Benodigde functies ophalen
require_once __DIR__ . '/../src/shop.php';


// Verbinding maken met de database
$db = database();


// Producten uit de winkelwagen ophalen
$rows = cartRows($db);


// Terugsturen als de winkelwagen leeg is
if (!$rows) {
    redirect('cart.php');
}


// Kortingscode en foutmelding instellen
$code = $_SESSION['discount'] ?? '';
$error = '';


// ==========================================
// 1. Bestelformulier verwerken
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Formulier controleren op veiligheid
    verifyPost();


    // Klantgegevens ophalen
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');


    // E-mailadres van ingelogde gebruiker gebruiken
    if (user()) {
        $email = user()['email'];
    }


    // Klantgegevens controleren
    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !$address ||
        strlen($address) > 255
    ) {

        $error = 'Vul geldige gegevens in.';

    } else {

        try {

            // ==========================================
            // 2. Databasetransactie starten
            // ==========================================

            $db->beginTransaction();


            // Kortingscode tijdelijk vergrendelen
            if ($code !== '') {

                $lock = $db->prepare(
                    'SELECT id
                     FROM discount_codes
                     WHERE code = ?
                     FOR UPDATE'
                );

                $lock->execute([$code]);
                $lock->fetch();

            }


            // ==========================================
            // 3. Productvoorraad controleren
            // ==========================================

            $locked = [];

            foreach ($rows as $row) {

                // Product ophalen en tijdelijk vergrendelen
                $stmt = $db->prepare(
                    'SELECT *
                     FROM products
                     WHERE id = ?
                     FOR UPDATE'
                );

                $stmt->execute([$row['id']]);

                $p = $stmt->fetch();


                // Controleren of er voldoende voorraad is
                if (!$p || $p['stock'] < $row['quantity']) {

                    throw new RuntimeException(
                        'Onvoldoende voorraad.'
                    );

                }


                // Besteld aantal toevoegen aan de productgegevens
                $p['quantity'] = $row['quantity'];

                $locked[] = $p;

            }


            // ==========================================
            // 4. Totaalprijs en korting berekenen
            // ==========================================

            $total = totals(
                $db,
                $locked,
                $code,
                $email
            );


            // Controleren of de kortingscode geldig is
            if ($code && !$total['valid']) {

                throw new RuntimeException(
                    'Kortingscode niet geldig. Verwijder deze in de winkelwagen.'
                );

            }


            // ==========================================
            // 5. Bestelling opslaan
            // ==========================================

            $stmt = $db->prepare(
                'INSERT INTO orders (
                    user_id,
                    email,
                    address,
                    subtotal,
                    discount,
                    total,
                    discount_code
                )
                VALUES (?, ?, ?, ?, ?, ?, ?)'
            );

            $stmt->execute([
                user()['id'] ?? null,
                $email,
                $address,
                $total['subtotal'],
                $total['discount'],
                $total['total'],
                $code ?: null
            ]);


            // ID van de nieuwe bestelling ophalen
            $order = $db->lastInsertId();


            // ==========================================
            // 6. Bestelregels opslaan
            // ==========================================

            foreach ($locked as $p) {

                // Product toevoegen aan de bestelling
                $db->prepare(
                    'INSERT INTO order_items (
                        order_id,
                        product_id,
                        quantity,
                        price
                    )
                    VALUES (?, ?, ?, ?)'
                )->execute([
                    $order,
                    $p['id'],
                    $p['quantity'],
                    $p['price']
                ]);


                // Voorraad van het product verminderen
                $db->prepare(
                    'UPDATE products
                     SET stock = stock - ?
                     WHERE id = ?'
                )->execute([
                    $p['quantity'],
                    $p['id']
                ]);

            }


            // ==========================================
            // 7. Bestelling definitief afronden
            // ==========================================

            // Alle databasewijzigingen definitief opslaan
            $db->commit();


            // Winkelwagen en kortingscode leegmaken
            unset(
                $_SESSION['cart'],
                $_SESSION['discount']
            );


            // Laatste bestelnummer bewaren
            $_SESSION['last_order'] = $order;


            // Naar de bestelbevestiging gaan
            redirect('confirmation.php');


        } catch (Throwable $e) {

            // Databasewijzigingen terugdraaien bij een fout
            if ($db->inTransaction()) {
                $db->rollBack();
            }


            // Foutmelding instellen
            $error = $e instanceof PDOException
                ? 'Bestellen mislukt. Probeer opnieuw.'
                : $e->getMessage();

        }

    }

}


// Paginatitel instellen
$title = 'Afrekenen';


// Header toevoegen
require __DIR__ . '/../templates/header.php';

?>


<!-- Afrekenpagina -->
<section class="section">

    <h1>Afrekenen</h1>


    <!-- Melding over de testomgeving -->
    <p>
        Schooldemo: er wordt geen echte betaling uitgevoerd.
    </p>


    <!-- Foutmelding weergeven -->
    <p role="alert">
        <?= escape($error) ?>
    </p>


    <!-- Prijsoverzicht weergeven -->
    <?php

    summary(
        totals(
            $db,
            $rows,
            $code,
            user()['email'] ?? ''
        )
    );

    ?>


    <!-- =====================================
         8. Afrekenformulier
         ===================================== -->

    <form method="post" class="stack">

        <?php csrfField(); ?>


        <!-- E-mailadres -->
        <label>
            E-mail

            <input
                type="email"
                name="email"
                required
                value="<?= escape(user()['email'] ?? '') ?>"
                <?= user() ? 'readonly' : '' ?>
            >
        </label>


        <!-- Bezorgadres -->
        <label>
            Bezorgadres

            <input
                name="address"
                required
                maxlength="255"
            >
        </label>


        <!-- Bestelling plaatsen -->
        <button class="button">
            Plaats testbestelling
        </button>

    </form>

</section>


<?php

// Footer toevoegen
require __DIR__ . '/../templates/footer.php';

?>
