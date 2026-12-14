
<?php

// ==========================================
// Chef's Choice - Mijn account
// ==========================================


// Benodigde functies ophalen
require_once __DIR__ . '/../src/shop.php';


// Controleren of de gebruiker is ingelogd
requireUser();


// Verbinding maken met de database
$db = database();


// Formulier verwerken
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Formulier controleren op veiligheid
    verifyPost();

    // Gebruiker uitloggen
    if (isset($_POST['logout'])) {
        unset($_SESSION['user']);
        session_regenerate_id(true);

        redirect('index.php');
    }

    // Retourreden ophalen
    $reason = trim($_POST['reason'] ?? '');

    // Retourreden controleren
    if ($reason && strlen($reason) <= 1000) {

        // Retouraanvraag toevoegen aan de database
        $db->prepare(
            'INSERT IGNORE INTO returns (order_id, reason)
             SELECT id, ?
             FROM orders
             WHERE id = ? AND user_id = ?'
        )->execute([
            $reason,
            (int) ($_POST['order'] ?? 0),
            user()['id']
        ]);

    }

    // Terugkeren naar de accountpagina
    redirect('account.php');
}


// Bestellingen en retourstatus ophalen
$stmt = $db->prepare(
    'SELECT o.*, r.status AS return_status
     FROM orders o
     LEFT JOIN returns r ON r.order_id = o.id
     WHERE o.user_id = ?
     ORDER BY o.id DESC'
);

$stmt->execute([user()['id']]);

$orders = $stmt->fetchAll();


// Paginatitel instellen
$title = 'Mijn account';


// Header toevoegen
require __DIR__ . '/../templates/header.php';

?>


<!-- Accountpagina -->
<section class="section">

    <!-- Persoonlijke begroeting -->
    <h1>Hallo <?= escape(user()['name']) ?></h1>


    <!-- Uitlogformulier -->
    <form method="post">

        <?php csrfField(); ?>

        <button name="logout" value="1">
            Uitloggen
        </button>

    </form>


    <!-- Bestelgeschiedenis -->
    <h2>Bestelgeschiedenis</h2>

    <?php foreach ($orders as $order): ?>

        <article class="notice">

            <!-- Bestelnummer -->
            <h3>Bestelling #<?= (int) $order['id'] ?></h3>

            <!-- Totaalprijs en bestelstatus -->
            <p>
                <?= price($order['total']) ?>
                ·
                <?= escape($order['status']) ?>
            </p>


            <!-- Controleren of er een retouraanvraag bestaat -->
            <?php if ($order['return_status']): ?>

                <p>
                    Retour: <?= escape($order['return_status']) ?>
                </p>

            <?php else: ?>

                <!-- Retourformulier -->
                <form method="post">

                    <?php csrfField(); ?>

                    <input
                        type="hidden"
                        name="order"
                        value="<?= (int) $order['id'] ?>"
                    >

                    <label>
                        Retourreden

                        <input
                            name="reason"
                            required
                            maxlength="1000"
                        >
                    </label>

                    <button>
                        Retour aanvragen
                    </button>

                </form>

            <?php endif; ?>

        </article>

    <?php endforeach; ?>


    <!-- Melding wanneer er geen bestellingen zijn -->
    <?php if (!$orders): ?>

        <p>Nog geen bestellingen.</p>

    <?php endif; ?>


    <!-- Link naar de cadeaubonpagina -->
    <a href="gift-card.php">
        Cadeaubon ontwerpen
    </a>

</section>


<?php

// Footer toevoegen
require __DIR__ . '/../templates/footer.php';

?>
