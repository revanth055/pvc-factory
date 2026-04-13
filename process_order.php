<?php
require_once 'includes/db.php';

if ($_POST) {
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $product = $_POST['product'] ?? '';
    $size = $_POST['size'] ?? '';
    $quantity = $_POST['quantity'] ?? 0;
    $location = $_POST['location'] ?? '';

    $pdo = getDBConnection();
    $stmt = $pdo->prepare("INSERT INTO orders (name, phone, product, size, quantity, location) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $phone, $product, $size, $quantity, $location]);

    $success = 'Order placed successfully! We will contact you soon.';
    header('Location: products.php?success=' . urlencode($success));
    exit;
} else {
    header('Location: products.php');
}
?>
