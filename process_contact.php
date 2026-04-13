<?php
require_once 'includes/db.php';

if ($_POST) {
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $location = $_POST['location'] ?? '';
    $message = $_POST['message'] ?? '';

    $pdo = getDBConnection();
    $stmt = $pdo->prepare("INSERT INTO contacts (name, phone, location, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $phone, $location, $message]);

    $success = 'Thank you! Your inquiry has been sent. We will contact you soon.';
    header('Location: contact.php?success=' . urlencode($success));
    exit;
} else {
    header('Location: contact.php');
}
?>
