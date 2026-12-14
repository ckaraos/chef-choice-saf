
<?php

// ==========================================
// Chef's Choice - Productfuncties
// ==========================================


// Databaseverbinding en hulpfuncties ophalen
require_once __DIR__ . '/database.php';


// ==========================================
// 1. Meerdere producten ophalen
// ==========================================

function getProducts(PDO $db, string $search = '', int $category = 0): array
{

    // Basisquery voor producten en categorieën
    $sql = 'SELECT p.*, c.name AS category
            FROM products p
            JOIN categories c ON c.id = p.category_id
            WHERE 1=1';


    // Lege array voor de queryparameters
    $params = [];


    // Producten filteren op zoekterm
    if ($search !== '') {

        $sql .= ' AND p.name LIKE ?';

        $params[] = '%' . $search . '%';

    }


    // Producten filteren op categorie
    if ($category > 0) {

        $sql .= ' AND p.category_id = ?';

        $params[] = $category;

    }


    // SQL-query voorbereiden en sorteren op product-ID
    $stmt = $db->prepare($sql . ' ORDER BY p.id');


    // SQL-query uitvoeren met de parameters
    $stmt->execute($params);


    // Alle gevonden producten teruggeven
    return $stmt->fetchAll();

}


// ==========================================
// 2. Eén specifiek product ophalen
// ==========================================

function getProduct(PDO $db, int $id): ?array
{

    // Product en bijbehorende categorie ophalen
    $stmt = $db->prepare(
        'SELECT p.*, c.name AS category
         FROM products p
         JOIN categories c ON c.id = p.category_id
         WHERE p.id = ?'
    );


    // SQL-query uitvoeren met het product-ID
    $stmt->execute([$id]);


    // Product teruggeven of null als het niet bestaat
    return $stmt->fetch() ?: null;

}
