<?php
session_start();
include(__DIR__ . '/../db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$id = $_GET['id'];

$stmt = $PDO->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: products.php");
    exit;
}

if (!empty($product['image'])) {
    $imagePath = __DIR__ . '/../uploads/' . $product['image'];
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
}

$deleteStmt = $PDO->prepare("DELETE FROM products WHERE id = ?");
$deleteStmt->execute([$id]);

header("Location: products.php");
exit;