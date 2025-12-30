<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

$message = "";

if (isset($_POST['save'])) {
    $cid = $_POST['customer_id'];
    $amount = $_POST['amount'];
    $date = $_POST['sale_date'];

    if (mysqli_query($conn, "INSERT INTO sales VALUES ('','$cid','$amount','$date')")) {
        $message = "<div class='alert alert-success'>Sale recorded successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Sale | Customer & Sales System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .card {
            width: 400px;
        }
    </style>
</head>
<body>

<div class="card shadow">
    <div class="card-header bg-warning text-dark text-center">
        <h4><i class="bi bi-cart-plus-fill"></i> Add Sale</h4>
    </div>

    <div class="card-body">
        <?php echo $message; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Customer ID</label>
                <input type="number" name="customer_id" class="form-control" placeholder="Enter customer ID" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Amount (TZS)</label>
                <input type="number" step="0.01" name="amount" class="form-control" placeholder="Enter amount" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Sale Date</label>
                <input type="date" name="sale_date" class="form-control" required>
            </div>

            <button name="save" class="btn btn-warning w-100">
                <i class="bi bi-save"></i> Record Sale
            </button>
        </form>
    </div>

    <div class="card-footer text-center">
        <a href="dashboard.php" class="btn btn-secondary">
            <i class="bi bi-house-door"></i> Back to Dashboard
        </a>
    </div>
</div>

</body>
</html>
