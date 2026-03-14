<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h3 class="mb-0">Admin Dashboard</h3>
        </div>
        <div class="card-body">
            <h4>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h4>
            <p>You are logged in as <strong>Admin</strong>.</p>

            <div class="mt-4 d-flex gap-2 flex-wrap">
                <a href="products.php" class="btn btn-primary">View Products</a>
                <a href="add_product.php" class="btn btn-success">Add Product</a>
                <a href="../user/index.php" class="btn btn-warning">View User Side</a>
                <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>