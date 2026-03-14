<?php
session_start();
include(__DIR__ . '/../db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$stmt = $PDO->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">
            Welcome <?php echo htmlspecialchars($_SESSION['user_name']); ?>
        </span>

        <div class="d-flex gap-2">
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="../admin/dashboard.php" class="btn btn-warning">Admin Dashboard</a>
            <?php endif; ?>

            <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="text-center mb-4">Our Products</h2>

    <div class="row mb-4 justify-content-center">
    <div class="col-md-5">
        <div class="input-group">
            <input type="text" id="searchInput" class="form-control" placeholder="Search products...">
            <button class="btn btn-primary" id="searchBtn">Search</button>
        </div>
    </div>
</div>

<p id="noResults" class="text-center text-danger fw-bold" style="display:none;">
    No products found
</p>

    <div class="row">
        <?php foreach ($products as $product): ?>
            <div class="col-md-4 mb-4 product-card">
                <div class="card shadow-sm h-100">

                    <?php if ($product['image']): ?>
                        <img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                             class="card-img-top" 
                             style="height:220px; object-fit:cover;" 
                             alt="Product Image">
                    <?php endif; ?>

                    <div class="card-body">
                        <h5 class="card-title product-name">
                            <?php echo htmlspecialchars($product['product_name']); ?>
                        </h5>

                        <p class="card-text">
                            <?php echo htmlspecialchars(substr($product['description'], 0, 80)); ?>...
                        </p>

                        <h6 class="text-primary mb-3">
                            $<?php echo htmlspecialchars($product['price']); ?>
                        </h6>

                        <p class="text-muted">
                            Stock: <?php echo htmlspecialchars($product['stock']); ?>
                        </p>

                        <a href="product_details.php?id=<?php echo $product['id']; ?>" class="btn btn-dark w-100">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="../assets/js/user-products.js"></script>

</body>
</html>