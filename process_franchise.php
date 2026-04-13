<?php
require_once 'includes/db.php';

if ($_POST) {
    $name = $_POST['name'] ?? '';
    $experience = $_POST['experience'] ?? '';
    $investment = $_POST['investment'] ?? '';
    $location = $_POST['location'] ?? '';

    $pdo = getDBConnection();
    $stmt = $pdo->prepare("INSERT INTO franchises (name, experience, investment, location) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $experience, $investment, $location]);

    $success = 'Thank you for your franchise application! We will review and contact you soon.';
    header('Location: franchise.php?success=' . urlencode($success));
    exit;
} else {
    header('Location: franchise.php');
}
?>
