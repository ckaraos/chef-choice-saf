
<?php

// ==========================================
// Chef's Choice - Databaseverbinding
// ==========================================


// ==========================================
// 1. Verbinding maken met MySQL
// ==========================================

function database(): PDO
{

    // Databasegegevens instellen
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '3306';
    $user = getenv('DB_USER') ?: 'root';


    // Databasewachtwoord ophalen
    $password = getenv('DB_PASSWORD');


    // Leeg wachtwoord gebruiken als er geen wachtwoord is ingesteld
    $password = $password === false ? '' : $password;


    // Verbinding maken met de MySQL-database via PDO
    return new PDO(
        "mysql:host=$host;port=$port;dbname=chefs_choice;charset=utf8mb4",
        $user,
        $password,
        [

            // Databasefouten als exceptions behandelen
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            // Resultaten als associatieve arrays ophalen
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            // Echte prepared statements gebruiken
            PDO::ATTR_EMULATE_PREPARES => false

        ]
    );

}


// ==========================================
// 2. HTML-uitvoer beveiligen
// ==========================================

function escape(string $value): string
{

    // Speciale HTML-tekens omzetten om XSS te helpen voorkomen
    return htmlspecialchars(
        $value,
        ENT_QUOTES,
        'UTF-8'
    );

}


// ==========================================
// 3. Productprijzen formatteren
// ==========================================

function price($value): string
{

    // Bedrag omzetten naar Nederlandse valutaopmaak
    return '€ ' . number_format(
        (float) $value,
        2,
        ',',
        '.'
    );

}
