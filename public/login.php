
<?php

// ==========================================
// Chef's Choice - Inloggen
// ==========================================


// Benodigde functies ophalen
require_once __DIR__ . '/../src/shop.php';


// Foutmelding standaard leeg instellen
$error = '';


// ==========================================
// 1. Inlogformulier verwerken
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Formulier controleren op veiligheid
    verifyPost();


    // Gebruiker zoeken op basis van het e-mailadres
    $stmt = database()->prepare(
        'SELECT *
         FROM users
         WHERE email = ?'
    );


    // SQL-query uitvoeren
    $stmt->execute([
        trim($_POST['email'] ?? '')
    ]);


    // Gebruikersgegevens ophalen
    $u = $stmt->fetch();


    // E-mailadres en wachtwoord controleren
    if (
        $u &&
        password_verify(
            $_POST['password'] ?? '',
            $u['password_hash']
        )
    ) {

        // Nieuw sessie-ID aanmaken voor extra veiligheid
        session_regenerate_id(true);


        // Wachtwoordhash uit de gebruikersgegevens verwijderen
        unset($u['password_hash']);


        // Gebruikersgegevens opslaan in de sessie
        $_SESSION['user'] = $u;


        // Gebruiker doorsturen naar de accountpagina
        redirect('account.php');

    }


    // Foutmelding bij onjuiste inloggegevens
    $error = 'Onjuiste inloggegevens.';

}


// Paginatitel instellen
$title = 'Inloggen';


// Header toevoegen
require __DIR__ . '/../templates/header.php';

?>


<!-- =====================================
     2. Inlogpagina
     ===================================== -->

<section class="section">

    <h1>Inloggen</h1>


    <!-- Foutmelding weergeven -->
    <p role="alert">
        <?= escape($error) ?>
    </p>


    <!-- =====================================
         3. Inlogformulier
         ===================================== -->

    <form class="stack" method="post">

        <?php csrfField(); ?>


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
                required
            >
        </label>


        <!-- Inlogknop -->
        <button class="button">
            Inloggen
        </button>

    </form>


    <!-- Link naar de registratiepagina -->
    <a href="register.php">
        Account aanmaken
    </a>

</section>


<?php

// Footer toevoegen
require __DIR__ . '/../templates/footer.php';

?>
