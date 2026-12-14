
<?php

// ==========================================
// Chef's Choice - Review plaatsen
// ==========================================


// Benodigde functies ophalen
require_once __DIR__ . '/../src/shop.php';


// Controleren of de gebruiker is ingelogd
requireUser();


// ==========================================
// 1. Formulier controleren
// ==========================================


// Alleen POST-verzoeken toestaan
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    redirect('products.php');

}


// Formulier controleren op veiligheid
verifyPost();


// ==========================================
// 2. Reviewgegevens ophalen
// ==========================================


// Product-ID ophalen
$id = (int) ($_POST['id'] ?? 0);


// Beoordeling ophalen
$rating = (int) ($_POST['rating'] ?? 0);


// Reviewtekst ophalen
$body = trim($_POST['body'] ?? '');


// ==========================================
// 3. Reviewgegevens controleren
// ==========================================

if (
    $rating >= 1 &&
    $rating <= 5 &&
    $body &&
    strlen($body) <= 1000 &&
    getProduct(database(), $id)
) {

    // ==========================================
    // 4. Review opslaan in de database
    // ==========================================

    database()->prepare(
        'INSERT INTO reviews (
            product_id,
            user_id,
            rating,
            body
        )
        VALUES (?, ?, ?, ?)'
    )->execute([
        $id,
        user()['id'],
        $rating,
        $body
    ]);

}


// ==========================================
// 5. Terugkeren naar de productpagina
// ==========================================

redirect('product.php?id=' . $id);
