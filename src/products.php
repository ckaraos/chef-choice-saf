<?php
require_once __DIR__ . '/database.php';
// Haal producten op met optionele zoekterm en categorie.
function getProducts(PDO $db, string $search = '', int $category = 0): array
{
    $sql = 'SELECT p.*, c.name AS category FROM products p JOIN categories c ON c.id = p.category_id WHERE 1=1';
    $params = [];
    if ($search !== '') {
        $sql .= ' AND p.name LIKE ?';
        $params[] = '%' . $search . '%';
    }
    if ($category > 0) {
        $sql .= ' AND p.category_id = ?';
        $params[] = $category;
    }
    $stmt = $db->prepare($sql . ' ORDER BY p.id');
    $stmt->execute($params);
    return $stmt->fetchAll();
}
function getProduct(PDO $db, int $id): ?array
{
    $stmt = $db->prepare('SELECT p.*, c.name AS category FROM products p JOIN categories c ON c.id = p.category_id WHERE p.id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}
