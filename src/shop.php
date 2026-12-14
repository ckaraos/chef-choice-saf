
<?php

// ==========================================
// Chef's Choice - Webshopfuncties
// ==========================================


// Benodigde productfuncties ophalen
require_once __DIR__ . '/products.php';


// ==========================================
// 1. PHP-sessies starten
// ==========================================


// Sessies bewaren de winkelwagen en de ingelogde gebruiker
if (session_status() === PHP_SESSION_NONE) {

    session_start();

}


// ==========================================
// 2. CSRF-beveiliging
// ==========================================


// Uniek beveiligingstoken aanmaken
function token(): string
{

    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));

}


// Verborgen beveiligingsveld toevoegen aan formulieren
function csrfField(): void
{

    echo '<input type="hidden" name="csrf" value="' . escape(token()) . '">';

}


// Beveiligingstoken van het formulier controleren
function verifyPost(): void
{

    if (!hash_equals(token(), (string) ($_POST['csrf'] ?? ''))) {

        // Toegang weigeren bij een ongeldig token
        http_response_code(403);

        exit('Ongeldig formulier.');

    }

}


// ==========================================
// 3. Gebruikers en toegangscontrole
// ==========================================


// Gegevens van de ingelogde gebruiker ophalen
function user(): ?array
{

    return $_SESSION['user'] ?? null;

}


// Gebruiker doorsturen naar een andere pagina
function redirect(string $page): void
{

    header('Location: ' . $page);

    exit;

}


// Controleren of de gebruiker toegang heeft
function requireUser(bool $admin = false): void
{

    // Niet-ingelogde gebruikers naar de inlogpagina sturen
    if (!user()) {

        redirect('login.php');

    }


    // Controleren of de gebruiker beheerder is
    if ($admin && user()['role'] !== 'admin') {

        http_response_code(403);

        exit('Geen toegang.');

    }

}


// ==========================================
// 4. Winkelwagengegevens ophalen
// ==========================================

function cartRows(PDO $db): array
{

    // Lege array voor de producten
    $rows = [];


    // Alle producten uit de winkelwagensessie ophalen
    foreach ($_SESSION['cart'] ?? [] as $id => $quantity) {

        // Productgegevens ophalen uit de database
        $product = getProduct($db, (int) $id);


        // Controleren of het product nog bestaat
        if ($product) {

            // Aantal toevoegen aan de productgegevens
            $product['quantity'] = $quantity;


            // Product toevoegen aan de resultaten
            $rows[] = $product;

        }

    }


    // Alle winkelwagenproducten teruggeven
    return $rows;

}


// ==========================================
// 5. Subtotaal en korting berekenen
// ==========================================

function totals(
    PDO $db,
    array $rows,
    string $code,
    string $email = ''
): array
{

    // Subtotaal standaard op nul instellen
    $subtotal = 0;


    // Subtotaal berekenen in centen
    foreach ($rows as $row) {

        $subtotal += (int) round($row['price'] * 100)
            * $row['quantity'];

    }


    // Standaardwaarden voor de korting
    $discount = 0;
    $valid = false;


    // ==========================================
    // 6. Kortingscode controleren
    // ==========================================

    if ($code !== '') {

        // Actieve en geldige kortingscode ophalen
        $stmt = $db->prepare(
            'SELECT *
             FROM discount_codes
             WHERE code = ?
             AND active = 1
             AND (
                 expires IS NULL
                 OR expires >= CURRENT_DATE
             )'
        );


        // SQL-query uitvoeren
        $stmt->execute([$code]);


        // Kortingsgegevens ophalen
        $rule = $stmt->fetch();


        // Controleren of de kortingscode bestaat
        if ($rule) {

            $valid = true;


            // ==========================================
            // 7. Korting voor de eerste aankoop
            // ==========================================

            if ($rule['first_only'] && $email !== '') {

                // Eerdere bestellingen van de klant tellen
                $stmt = $db->prepare(
                    'SELECT COUNT(*)
                     FROM orders
                     WHERE email = ?
                     OR user_id = ?'
                );


                // E-mailadres en gebruikers-ID meegeven
                $stmt->execute([
                    $email,
                    user()['id'] ?? null
                ]);


                // Korting alleen toestaan bij de eerste bestelling
                $valid = (int) $stmt->fetchColumn() === 0;

            }


            // Kortingsbedrag berekenen
            if ($valid) {

                $discount = (int) round(
                    $subtotal * (float) $rule['percent'] / 100
                );

            }

        }

    }


    // ==========================================
    // 8. Totaalprijs teruggeven
    // ==========================================


    // Bedragen omzetten van centen naar euro's
    return [
        'subtotal' => $subtotal / 100,
        'discount' => $discount / 100,
        'total' => ($subtotal - $discount) / 100,
        'valid' => $valid
    ];

}


// ==========================================
// 9. Prijsoverzicht weergeven
// ==========================================

function summary(array $total): void
{

    // Subtotaal weergeven
    echo '<p>Subtotaal: ' . price($total['subtotal']) . '</p>';


    // Kortingsbedrag weergeven
    echo '<p>Korting: ' . price($total['discount']) . '</p>';


    // Definitieve totaalprijs weergeven
    echo '<h2>Totaal: ' . price($total['total']) . '</h2>';

}
