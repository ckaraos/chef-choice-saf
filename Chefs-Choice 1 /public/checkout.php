<?php
require_once __DIR__ . '/../src/shop.php';
$db=database(); $rows=cartRows($db); if (!$rows) redirect('cart.php');
$code=$_SESSION['discount'] ?? ''; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verifyPost(); $email=trim($_POST['email'] ?? ''); $address=trim($_POST['address'] ?? '');
    if (user()) $email=user()['email'];
    if (!filter_var($email,FILTER_VALIDATE_EMAIL) || !$address || strlen($address)>255) $error='Vul geldige gegevens in.';
    else {
        // Vergrendel voorraad en kortingscode tijdens het opslaan van de bestelling.
        try {
            $db->beginTransaction();
            if ($code !== '') { $lock=$db->prepare('SELECT id FROM discount_codes WHERE code=? FOR UPDATE'); $lock->execute([$code]); $lock->fetch(); }
            $locked=[];
            foreach ($rows as $row) {
                $stmt=$db->prepare('SELECT * FROM products WHERE id=? FOR UPDATE'); $stmt->execute([$row['id']]); $p=$stmt->fetch();
                if (!$p || $p['stock']<$row['quantity']) throw new RuntimeException('Onvoldoende voorraad.');
                $p['quantity']=$row['quantity']; $locked[]=$p;
            }
            $total=totals($db,$locked,$code,$email);
            if ($code && !$total['valid']) throw new RuntimeException('Kortingscode niet geldig. Verwijder deze in de winkelwagen.');
            $stmt=$db->prepare('INSERT INTO orders (user_id,email,address,subtotal,discount,total,discount_code) VALUES (?,?,?,?,?,?,?)');
            $stmt->execute([user()['id'] ?? null,$email,$address,$total['subtotal'],$total['discount'],$total['total'],$code ?: null]); $order=$db->lastInsertId();
            foreach ($locked as $p) {
                $db->prepare('INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)')->execute([$order,$p['id'],$p['quantity'],$p['price']]);
                $db->prepare('UPDATE products SET stock=stock-? WHERE id=?')->execute([$p['quantity'],$p['id']]);
            }
            $db->commit(); unset($_SESSION['cart'],$_SESSION['discount']); $_SESSION['last_order']=$order; redirect('confirmation.php');
        } catch (Throwable $e) { if ($db->inTransaction()) $db->rollBack(); $error=$e instanceof PDOException ? 'Bestellen mislukt. Probeer opnieuw.' : $e->getMessage(); }
    }
}
$title='Afrekenen'; require __DIR__ . '/../templates/header.php'; ?>
<section class="section"><h1>Afrekenen</h1><p>Schooldemo: er wordt geen echte betaling uitgevoerd.</p><p role="alert"><?= escape($error) ?></p><?php summary(totals($db,$rows,$code,user()['email'] ?? '')); ?><form method="post" class="stack"><?php csrfField(); ?><label>E-mail<input type="email" name="email" required value="<?= escape(user()['email'] ?? '') ?>" <?= user()?'readonly':'' ?>></label><label>Bezorgadres<input name="address" required maxlength="255"></label><button class="button">Plaats testbestelling</button></form></section><?php require __DIR__ . '/../templates/footer.php'; ?>
