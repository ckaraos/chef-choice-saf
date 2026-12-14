<?php
require_once __DIR__ . '/products.php';
// Sessies bewaren de winkelwagen en de ingelogde gebruiker.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function token(): string {
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}
function csrfField(): void {
    echo '<input type="hidden" name="csrf" value="' . escape(token()) . '">';
}
function verifyPost(): void {
    if (!hash_equals(token(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Ongeldig formulier.');
    }
}
function user(): ?array { return $_SESSION['user'] ?? null; }
function redirect(string $page): void { header('Location: ' . $page); exit; }
function requireUser(bool $admin = false): void {
    if (!user()) redirect('login.php');
    if ($admin && user()['role'] !== 'admin') { http_response_code(403); exit('Geen toegang.'); }
}
function cartRows(PDO $db): array {
    $rows = [];
    foreach ($_SESSION['cart'] ?? [] as $id => $quantity) {
        $product = getProduct($db, (int) $id);
        if ($product) { $product['quantity'] = $quantity; $rows[] = $product; }
    }
    return $rows;
}
function totals(PDO $db, array $rows, string $code, string $email = ''): array {
    $subtotal = 0;
    foreach ($rows as $row) $subtotal += (int) round($row['price'] * 100) * $row['quantity'];
    $discount = 0;
    $valid = false;
    if ($code !== '') {
        $stmt = $db->prepare('SELECT * FROM discount_codes WHERE code=? AND active=1 AND (expires IS NULL OR expires >= CURRENT_DATE)');
        $stmt->execute([$code]);
        $rule = $stmt->fetch();
        if ($rule) {
            $valid = true;
            if ($rule['first_only'] && $email !== '') {
                $stmt = $db->prepare('SELECT COUNT(*) FROM orders WHERE email=? OR user_id=?');
                $stmt->execute([$email, user()['id'] ?? null]);
                $valid = (int) $stmt->fetchColumn() === 0;
            }
            if ($valid) $discount = (int) round($subtotal * (float) $rule['percent'] / 100);
        }
    }
    return ['subtotal'=>$subtotal/100,'discount'=>$discount/100,'total'=>($subtotal-$discount)/100,'valid'=>$valid];
}
function summary(array $total): void {
    echo '<p>Subtotaal: ' . price($total['subtotal']) . '</p><p>Korting: ' . price($total['discount']) . '</p><h2>Totaal: ' . price($total['total']) . '</h2>';
}
