<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Customer & Sales System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            transition: 0.3s;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">Customer & Sales System</span>
        <span class="text-white">
            Welcome, <?php echo $_SESSION['user']; ?>
        </span>
    </div>
</nav>

<div class="container mt-4">

    <h4 class="mb-4">Dashboard</h4>

    <div class="row">

        <div class="col-md-4 mb-3">
            <div class="card card-hover shadow text-center">
                <div class="card-body">
                    <i class="bi bi-person-plus-fill fs-1 text-success"></i>
                    <h5 class="mt-2">Add Customer</h5>
                    <a href="AddCust.php" class="btn btn-success mt-2">Open</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card card-hover shadow text-center">
                <div class="card-body">
                    <i class="bi bi-people-fill fs-1 text-primary"></i>
                    <h5 class="mt-2">View Customers</h5>
                    <a href="ViewCust.php" class="btn btn-primary mt-2">Open</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card card-hover shadow text-center">
                <div class="card-body">
                    <i class="bi bi-cart-plus-fill fs-1 text-warning"></i>
                    <h5 class="mt-2">Add Sale</h5>
                    <a href="AddSales.php" class="btn btn-warning mt-2">Open</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card card-hover shadow text-center">
                <div class="card-body">
                    <i class="bi bi-receipt-cutoff fs-1 text-info"></i>
                    <h5 class="mt-2">View Sales</h5>
                    <a href="ViewSales.php" class="btn btn-info mt-2">Open</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card card-hover shadow text-center">
                <div class="card-body">
                    <i class="bi bi-graph-up-arrow fs-1 text-dark"></i>
                    <h5 class="mt-2">Sales Report</h5>
                    <a href="Report.php" class="btn btn-dark mt-2">Open</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card card-hover shadow text-center">
                <div class="card-body">
                    <i class="bi bi-box-arrow-right fs-1 text-danger"></i>
                    <h5 class="mt-2">Logout</h5>
                    <a href="logout.php" class="btn btn-danger mt-2">Logout</a>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
