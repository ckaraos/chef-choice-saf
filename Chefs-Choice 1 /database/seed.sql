
-- ==========================================
-- Chef's Choice - Testgegevens
-- ==========================================

USE chefs_choice;


-- 1. Categorieën toevoegen
INSERT IGNORE INTO categories (id, name)
VALUES
    (1, 'Messen'),
    (2, 'Kookgerei'),
    (3, 'Bakbenodigdheden'),
    (4, 'Ingrediënten');


-- 2. Producten toevoegen
INSERT IGNORE INTO products (
    id,
    category_id,
    name,
    description,
    price,
    stock,
    image
)
VALUES

    -- Messen
    (
        1, 1,
        'Japans koksmes',
        'Japans koksmes voor hobbykoks die graag met kwaliteitsproducten koken.',
        89.95, 11, 'product-1.svg'
    ),
    (
        2, 1,
        'Santokumes',
        'Santokumes voor hobbykoks die graag met kwaliteitsproducten koken.',
        69.95, 12, 'product-2.svg'
    ),
    (
        3, 1,
        'Broodmes',
        'Broodmes voor hobbykoks die graag met kwaliteitsproducten koken.',
        39.95, 13, 'product-3.svg'
    ),
    (
        4, 1,
        'Officemes',
        'Officemes voor hobbykoks die graag met kwaliteitsproducten koken.',
        24.95, 14, 'product-4.svg'
    ),

    -- Kookgerei
    (
        5, 2,
        'Gietijzeren koekenpan',
        'Gietijzeren koekenpan voor hobbykoks die graag met kwaliteitsproducten koken.',
        49.95, 15, 'product-5.svg'
    ),
    (
        6, 2,
        'Gietijzeren braadpan',
        'Gietijzeren braadpan voor hobbykoks die graag met kwaliteitsproducten koken.',
        119.95, 16, 'product-6.svg'
    ),
    (
        7, 2,
        'RVS steelpan',
        'RVS steelpan voor hobbykoks die graag met kwaliteitsproducten koken.',
        39.95, 17, 'product-7.svg'
    ),
    (
        8, 2,
        'Grillpan',
        'Grillpan voor hobbykoks die graag met kwaliteitsproducten koken.',
        59.95, 18, 'product-8.svg'
    ),

    -- Bakbenodigdheden
    (
        9, 3,
        'Siliconen bakvorm',
        'Siliconen bakvorm voor hobbykoks die graag met kwaliteitsproducten koken.',
        19.95, 19, 'product-9.svg'
    ),
    (
        10, 3,
        'Springvorm',
        'Springvorm voor hobbykoks die graag met kwaliteitsproducten koken.',
        24.95, 20, 'product-10.svg'
    ),
    (
        11, 3,
        'Muffinvorm',
        'Muffinvorm voor hobbykoks die graag met kwaliteitsproducten koken.',
        22.95, 21, 'product-11.svg'
    ),
    (
        12, 3,
        'Cakevorm',
        'Cakevorm voor hobbykoks die graag met kwaliteitsproducten koken.',
        18.95, 22, 'product-12.svg'
    ),

    -- Ingrediënten
    (
        13, 4,
        'Zwarte truffelolie',
        'Zwarte truffelolie voor hobbykoks die graag met kwaliteitsproducten koken.',
        24.95, 23, 'product-13.svg'
    ),
    (
        14, 4,
        'Premium saffraan',
        'Premium saffraan voor hobbykoks die graag met kwaliteitsproducten koken.',
        14.95, 24, 'product-14.svg'
    ),
    (
        15, 4,
        'Vanille',
        'Vanille voor hobbykoks die graag met kwaliteitsproducten koken.',
        12.95, 25, 'product-15.svg'
    ),
    (
        16, 4,
        'Zeezout',
        'Zeezout voor hobbykoks die graag met kwaliteitsproducten koken.',
        8.95, 26, 'product-16.svg'
    );


-- 3. Testklanten toevoegen
INSERT IGNORE INTO users (
    id,
    name,
    email,
    password_hash,
    role
)
VALUES
    (
        1,
        'Emma',
        'emma@example.test',
        '$2y$12$D0QW6Zu5Wx6S4MSXmQPGbut4P5sBoIwtOcF9L.NU1/nGsw6ODKje2',
        'customer'
    ),
    (
        2,
        'Lisa',
        'lisa@example.test',
        '$2y$12$D0QW6Zu5Wx6S4MSXmQPGbut4P5sBoIwtOcF9L.NU1/nGsw6ODKje2',
        'customer'
    ),
    (
        3,
        'Thomas',
        'thomas@example.test',
        '$2y$12$D0QW6Zu5Wx6S4MSXmQPGbut4P5sBoIwtOcF9L.NU1/nGsw6ODKje2',
        'customer'
    ),
    (
        4,
        'Noah',
        'noah@example.test',
        '$2y$12$D0QW6Zu5Wx6S4MSXmQPGbut4P5sBoIwtOcF9L.NU1/nGsw6ODKje2',
        'customer'
    ),
    (
        5,
        'Sara',
        'sara@example.test',
        '$2y$12$D0QW6Zu5Wx6S4MSXmQPGbut4P5sBoIwtOcF9L.NU1/nGsw6ODKje2',
        'customer'
    );


-- 4. Kortingscodes toevoegen
INSERT IGNORE INTO discount_codes (
    code,
    percent,
    first_only
)
VALUES
    ('FIRSTCHEF', 10, TRUE),
    ('CHEF5', 5, FALSE);


-- 5. Recepten toevoegen
INSERT IGNORE INTO recipes (
    id,
    title,
    body
)
VALUES
    (
        1,
        'Pasta met truffelolie',
        'Kook pasta, meng met Parmezaan en voeg na het koken een beetje truffelolie toe.'
    ),
    (
        2,
        'Goudgele saffraanrijst',
        'Laat saffraan trekken in warm water en voeg toe aan rijst tijdens het koken.'
    );


-- 6. Producten koppelen aan recepten
INSERT IGNORE INTO product_recipes (
    product_id,
    recipe_id
)
VALUES
    (13, 1),
    (14, 2);


-- 7. Beheerdersaccount toevoegen
INSERT IGNORE INTO users (
    name,
    email,
    password_hash,
    role
)
VALUES (
    'Demo admin',
    'admin@example.test',
    '$2y$12$I3MS21jLjXFwFTuuRS2e6ehBGZIn2PDELZZTJQHIQA6yq5ddIqCVW',
    'admin'
);


-- 8. Wachtwoorden van testklanten bijwerken
UPDATE users
SET password_hash = '$2y$12$I3MS21jLjXFwFTuuRS2e6ehBGZIn2PDELZZTJQHIQA6yq5ddIqCVW'
WHERE email IN (
    'emma@example.test',
    'lisa@example.test',
    'thomas@example.test',
    'noah@example.test',
    'sara@example.test'
);
