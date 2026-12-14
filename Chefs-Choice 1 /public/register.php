
<?php

// ==========================================
// Chef's Choice - Registreren
// ==========================================


// Benodigde functies ophalen
require_once __DIR__ . '/../src/shop.php';


// Foutmelding standaard leeg instellen
$error = '';


// ==========================================
// 1. Registratieformulier verwerken
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Formulier controleren op veiligheid
    verifyPost();


    // Ingevoerde gebruikersgegevens ophalen
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';


    // ==========================================
    // 2. Gebruikersgegevens controleren
    // ==========================================

    if (
        !$name ||
        strlen($name) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 8 ||
        strlen($password) > 72
    ) {

        // Foutmelding bij ongeldige gegevens
        $error = 'Controleer je gegevens (wachtwoord 8–72 tekens).';

    } else {

        try {

            // ==========================================
            // 3. Nieuw account opslaan
            // ==========================================

            // Gebruiker toevoegen aan de database
            database()->prepare(
                'INSERT INTO users (
                    name,
                    email,
                    password_hash
                )
                VALUES (?, ?, ?)'
            )->execute([
                $name,
                $email,
                password_hash($password, PASSWORD_DEFAULT)
            ]);


            // Gebruiker doorsturen naar de inlogpagina
            redirect('login.php');


        } catch (PDOException $e) {

            // Foutmelding bij een mislukte registratie
            $error = 'Registreren mislukt. Mogelijk bestaat dit account al.';

        }

    }

}


// Paginatitel instellen
$title = 'Registreren';


// Header toevoegen
require __DIR__ . '/../templates/header.php';

?>


<!-- =====================================
     4. Registratiepagina
     ===================================== -->

<section class="section">

    <h1>Registreren</h1>


    <!-- Foutmelding weergeven -->
    <p role="alert">
        <?= escape($error) ?>
    </p>


    <!-- =====================================
         5. Registratieformulier
         ===================================== -->

    <form class="stack" method="post">

        <?php csrfField(); ?>


        <!-- Naam invoeren -->
        <label>
            Naam

            <input
                name="name"
                required
                maxlength="100"
            >
        </label>


        <!-- E-mailadres invoeren -->
        <label>
            E-mail

            <input
                type="email"
                name="email"
                required
            >
        </label>


        <!-- Wachtwoord invoeren -->
        <label>
            Wachtwoord

            <input
                type="password"
                name="password"
                minlength="8"
                maxlength="72"
                required
            >
        </label>


        <!-- Account aanmaken -->
        <button class="button">
            Registreren
        </button>

    </form>

</section>


<?php

// Footer toevoegen
require __DIR__ . '/../templates/footer.php';

?>
