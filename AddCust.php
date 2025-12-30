<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

$message = "";

if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    if (mysqli_query($conn, "INSERT INTO customers VALUES ('','$name','$phone','$email')")) {
        $message = "<div class='alert alert-success'>Customer added successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Customer | Customer & Sales System</title>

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
    <div class="card-header bg-success text-white text-center">
        <h4><i class="bi bi-person-plus-fill"></i> Add Customer</h4>
    </div>

    <div class="card-body">
        <?php echo $message; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Customer Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter customer name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" placeholder="Enter phone number">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter email">
            </div>

            <button name="save" class="btn btn-success w-100">
                <i class="bi bi-save"></i> Save Customer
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
