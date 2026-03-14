<?php
include(__DIR__ . '/../db.php');

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$stmt = $PDO->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "Product not found";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo htmlspecialchars($product['product_name']); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<div class="row">

<div class="col-md-6">

<img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" 
class="img-fluid">

</div>

<div class="col-md-6">

<h2><?php echo htmlspecialchars($product['product_name']); ?></h2>

<p class="mt-3">
<?php echo htmlspecialchars($product['description']); ?>
</p>

<h4 class="text-primary">
$<?php echo htmlspecialchars($product['price']); ?>
</h4>

<p>
Stock: <?php echo htmlspecialchars($product['stock']); ?>
</p>

<a href="index.php" class="btn btn-secondary">Back</a>

</div>

</div>

</div>

</body>
</html>