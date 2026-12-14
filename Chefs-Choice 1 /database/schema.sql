
-- ==========================================
-- Chef's Choice - Databasestructuur
-- ==========================================

-- Database aanmaken
CREATE DATABASE IF NOT EXISTS chefs_choice
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE chefs_choice;


-- 1. Categorieën
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);


-- 2. Gebruikers
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'customer'
);


-- 3. Producten
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL,
    image VARCHAR(255) NOT NULL,

    FOREIGN KEY (category_id) REFERENCES categories(id)
);


-- 4. Kortingscodes
CREATE TABLE IF NOT EXISTS discount_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(40) UNIQUE NOT NULL,
    percent DECIMAL(5, 2) NOT NULL,
    active BOOLEAN NOT NULL DEFAULT TRUE,
    first_only BOOLEAN NOT NULL DEFAULT FALSE,
    expires DATE NULL
);


-- 5. Bestellingen
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    email VARCHAR(254) NOT NULL,
    address VARCHAR(255) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    discount DECIMAL(10, 2) NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    discount_code VARCHAR(40) NULL,
    status VARCHAR(30) DEFAULT 'Nieuw',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id)
);


-- 6. Bestelregels
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,

    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);


-- 7. Productbeoordelingen
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL,
    body TEXT NOT NULL,

    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);


-- 8. Retouraanvragen
CREATE TABLE IF NOT EXISTS returns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL UNIQUE,
    reason TEXT NOT NULL,
    status VARCHAR(30) DEFAULT 'Aangevraagd',

    FOREIGN KEY (order_id) REFERENCES orders(id)
);


-- 9. Recepten
CREATE TABLE IF NOT EXISTS recipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150),
    body TEXT
);


-- 10. Koppeltabel voor producten en recepten
CREATE TABLE IF NOT EXISTS product_recipes (
    product_id INT NOT NULL,
    recipe_id INT NOT NULL,

    PRIMARY KEY (product_id, recipe_id),

    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (recipe_id) REFERENCES recipes(id)
);


-- 11. Cadeaubonnen
CREATE TABLE IF NOT EXISTS gift_cards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    recipient VARCHAR(100),
    message VARCHAR(250),
    amount DECIMAL(10, 2),

    FOREIGN KEY (user_id) REFERENCES users(id)
);
