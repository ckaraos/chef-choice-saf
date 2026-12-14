
<?php

// ==========================================
// Chef's Choice - Beheerderspagina
// ==========================================


// Benodigde functies ophalen
require_once __DIR__ . '/../src/shop.php';


// Controleren of de gebruiker beheerder is
requireUser(true);


// Verbinding maken met de database
$db = database();

$error = '';


// ==========================================
// 1. Formulieren verwerken
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Formulier controleren op veiligheid
    verifyPost();

    // Actie en ID ophalen
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    try {

        // Product toevoegen of wijzigen
        if ($action === 'product') {

            // Productgegevens ophalen
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');

            $price = filter_var(
                $_POST['price'] ?? '',
                FILTER_VALIDATE_FLOAT
            );

            $stock = filter_var(
                $_POST['stock'] ?? '',
                FILTER_VALIDATE_INT
            );

            $category = (int) ($_POST['category'] ?? 0);


            // Productgegevens controleren
            if (
                !$name ||
                strlen($name) > 150 ||
                $price === false ||
                $price < 0 ||
                $stock === false ||
                $stock < 0
            ) {
                throw new RuntimeException(
                    'Ongeldige productgegevens.'
                );
            }


            // Bestaand product wijzigen
            if ($id) {

                $db->prepare(
                    'UPDATE products
                     SET name = ?,
                         description = ?,
                         price = ?,
                         stock = ?,
                         category_id = ?
                     WHERE id = ?'
                )->execute([
                    $name,
                    $description,
                    $price,
                    $stock,
                    $category,
                    $id
                ]);

            } else {

                // Nieuw product toevoegen
                $db->prepare(
                    'INSERT INTO products (
                        name,
                        description,
                        price,
                        stock,
                        category_id,
                        image
                    )
                    VALUES (?, ?, ?, ?, ?, ?)'
                )->execute([
                    $name,
                    $description,
                    $price,
                    $stock,
                    $category,
                    'product-1.svg'
                ]);

            }

        }


        // Product verwijderen
        elseif ($action === 'delete') {

            $db->prepare(
                'DELETE FROM products
                 WHERE id = ?'
            )->execute([$id]);

        }


        // Bestelstatus wijzigen
        elseif (
            $action === 'order' &&
            in_array(
                $_POST['status'] ?? '',
                ['Nieuw', 'Verwerkt', 'Verzonden'],
                true
            )
        ) {

            $db->prepare(
                'UPDATE orders
                 SET status = ?
                 WHERE id = ?'
            )->execute([
                $_POST['status'],
                $id
            ]);

        }


        // Kortingscode toevoegen of wijzigen
        elseif ($action === 'discount') {

            // Kortingsgegevens ophalen
            $code = strtoupper(trim($_POST['code'] ?? ''));

            $percent = filter_var(
                $_POST['percent'] ?? '',
                FILTER_VALIDATE_FLOAT
            );


            // Kortingsgegevens controleren
            if (
                !preg_match('/^[A-Z0-9_-]{1,40}$/', $code) ||
                $percent === false ||
                $percent <= 0 ||
                $percent > 100
            ) {
                throw new RuntimeException(
                    'Ongeldige korting.'
                );
            }


            // Kortingscode opslaan of bijwerken
            $db->prepare(
                'INSERT INTO discount_codes (
                    code,
                    percent,
                    active,
                    first_only
                )
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    percent = VALUES(percent),
                    active = VALUES(active),
                    first_only = VALUES(first_only)'
            )->execute([
                $code,
                $percent,
                isset($_POST['active']) ? 1 : 0,
                isset($_POST['first_only']) ? 1 : 0
            ]);

        }


        // Terugkeren naar de beheerderspagina
        redirect('admin.php');

    } catch (Throwable $e) {

        // Foutmelding instellen
        $error = $e instanceof PDOException
            ? 'Wijziging niet mogelijk (controleer relaties en gegevens).'
            : $e->getMessage();

    }

}


// ==========================================
// 2. Gegevens ophalen
// ==========================================


// Alle categorieën ophalen
$categories = $db->query(
    'SELECT * FROM categories'
)->fetchAll();


// Product ophalen dat gewijzigd moet worden
$edit = getProduct(
    $db,
    (int) ($_GET['edit'] ?? 0)
);


// Paginatitel instellen
$title = 'Beheer';


// Header toevoegen
require __DIR__ . '/../templates/header.php';

?>


<!-- Beheerderspagina -->
<section class="section">

    <h1>Beheer</h1>


    <!-- Foutmelding weergeven -->
    <p role="alert">
        <?= escape($error) ?>
    </p>


    <!-- =====================================
         3. Product toevoegen of wijzigen
         ===================================== -->

    <h2>Product toevoegen of wijzigen</h2>

    <form class="stack" method="post">

        <?php csrfField(); ?>


        <!-- Product-ID -->
        <input
            type="hidden"
            name="id"
            value="<?= (int) ($edit['id'] ?? 0) ?>"
        >


        <!-- Productnaam -->
        <label>
            Naam

            <input
                name="name"
                required
                maxlength="150"
                value="<?= escape($edit['name'] ?? '') ?>"
            >
        </label>


        <!-- Productbeschrijving -->
        <label>
            Beschrijving

            <textarea name="description"><?= escape($edit['description'] ?? '') ?></textarea>
        </label>


        <!-- Productprijs -->
        <label>
            Prijs

            <input
                name="price"
                type="number"
                min="0"
                step="0.01"
                required
                value="<?= escape((string) ($edit['price'] ?? '')) ?>"
            >
        </label>


        <!-- Productvoorraad -->
        <label>
            Voorraad

            <input
                name="stock"
                type="number"
                min="0"
                required
                value="<?= (int) ($edit['stock'] ?? 0) ?>"
            >
        </label>


        <!-- Productcategorie -->
        <label>
            Categorie

            <select name="category">

                <?php foreach ($categories as $c): ?>

                    <option
                        value="<?= (int) $c['id'] ?>"
                        <?= ($edit['category_id'] ?? null) == $c['id'] ? 'selected' : '' ?>
                    >
                        <?= escape($c['name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </label>


        <!-- Product opslaan -->
        <button
            class="button"
            name="action"
            value="product"
        >
            Opslaan
        </button>

    </form>


    <!-- =====================================
         4. Productoverzicht
         ===================================== -->

    <h2>Producten</h2>

    <?php foreach (getProducts($db) as $p): ?>

        <div class="cart-row">

            <!-- Productnaam en prijs -->
            <span>
                <?= escape($p['name']) ?>
                ·
                <?= price($p['price']) ?>
            </span>


            <!-- Product wijzigen -->
            <a href="admin.php?edit=<?= (int) $p['id'] ?>">
                Wijzigen
            </a>


            <!-- Product verwijderen -->
            <form method="post">

                <?php csrfField(); ?>

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int) $p['id'] ?>"
                >

                <button
                    name="action"
                    value="delete"
                >
                    Verwijderen
                </button>

            </form>

        </div>

    <?php endforeach; ?>


    <!-- =====================================
         5. Bestellingen beheren
         ===================================== -->

    <h2>Bestellingen</h2>

    <?php foreach ($db->query('SELECT * FROM orders ORDER BY id DESC') as $o): ?>

        <form method="post" class="filters">

            <?php csrfField(); ?>


            <!-- Bestel-ID -->
            <input
                type="hidden"
                name="id"
                value="<?= (int) $o['id'] ?>"
            >


            <!-- Bestelnummer en totaalprijs -->
            <span>
                #<?= (int) $o['id'] ?>
                ·
                <?= price($o['total']) ?>
            </span>


            <!-- Bestelstatus selecteren -->
            <select
                name="status"
                aria-label="Bestelstatus"
            >

                <?php foreach (['Nieuw', 'Verwerkt', 'Verzonden'] as $s): ?>

                    <option <?= $s === $o['status'] ? 'selected' : '' ?>>
                        <?= $s ?>
                    </option>

                <?php endforeach; ?>

            </select>


            <!-- Bestelstatus opslaan -->
            <button
                name="action"
                value="order"
            >
                Opslaan
            </button>

        </form>

    <?php endforeach; ?>


    <!-- =====================================
         6. Kortingscodes beheren
         ===================================== -->

    <h2>Kortingscodes</h2>


    <!-- Bestaande kortingscodes weergeven -->
    <?php foreach ($db->query('SELECT * FROM discount_codes') as $d): ?>

        <p>
            <?= escape($d['code']) ?>
            ·
            <?= escape((string) $d['percent']) ?>%
            ·
            <?= $d['active'] ? 'Actief' : 'Inactief' ?>
        </p>

    <?php endforeach; ?>


    <!-- Kortingscode toevoegen of wijzigen -->
    <form method="post" class="stack">

        <?php csrfField(); ?>


        <!-- Naam van de kortingscode -->
        <label>
            Code (bestaande code wijzigen door dezelfde naam)

            <input
                name="code"
                required
            >
        </label>


        <!-- Kortingspercentage -->
        <label>
            Percentage

            <input
                name="percent"
                type="number"
                min="0.01"
                max="100"
                step="0.01"
                required
            >
        </label>


        <!-- Kortingscode activeren -->
        <label>

            <input
                type="checkbox"
                name="active"
                checked
            >

            Actief

        </label>


        <!-- Korting alleen bij eerste aankoop -->
        <label>

            <input
                type="checkbox"
                name="first_only"
            >

            Alleen eerste aankoop

        </label>


        <!-- Kortingscode opslaan -->
        <button
            class="button"
            name="action"
            value="discount"
        >
            Opslaan
        </button>

    </form>

</section>


<?php

// Footer toevoegen
require __DIR__ . '/../templates/footer.php';

?>
