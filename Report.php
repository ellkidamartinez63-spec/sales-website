<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

$result = mysqli_query($conn, "SELECT SUM(amount) AS total FROM sales");
$row = mysqli_fetch_assoc($result);
$total = $row['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Report | Customer & Sales System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">Customer & Sales System</span>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>
</nav>

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow text-center">
                <div class="card-header bg-success text-white">
                    <h4><i class="bi bi-graph-up-arrow"></i> Sales Report</h4>
                </div>

                <div class="card-body">
                    <h6 class="text-muted">Total Sales Amount</h6>
                    <h2 class="text-success mt-3">
                        <?php echo number_format($total, 2); ?> TZS
                    </h2>
                </div>

                <div class="card-footer">
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

</body>
</html>
