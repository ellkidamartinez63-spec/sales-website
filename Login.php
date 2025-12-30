<?php
session_start();
include "db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Customer & Sales System</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(120deg, #0d6efd, #198754);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

<div class="card shadow-lg" style="width: 380px;">
    <div class="card-header text-center bg-dark text-white">
        <h4>Customer & Sales System</h4>
        <small>Login</small>
    </div>

    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter username" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

            <button type="submit" name="login" class="btn btn-primary w-100">
                Login
            </button>
        </form>

        <?php
        if (isset($_POST['login'])) {

            $u = $_POST['username'];
            $p = $_POST['password'];

            $query = "SELECT * FROM users WHERE username='$u'";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) == 1) {

                $row = mysqli_fetch_assoc($result);

                if (password_verify($p, $row['password'])) {
                    $_SESSION['user'] = $row['username'];
                    header("Location: dashboard.php");
                    exit();
                } else {
                    echo "<div class='alert alert-danger mt-3'>Wrong password!</div>";
                }

            } else {
                echo "<div class='alert alert-danger mt-3'>User not found!</div>";
            }
        }
        ?>
    </div>

    <div class="card-footer text-center">
        <small class="text-muted">
            © <?php echo date("Y"); ?> Customer & Sales System
        </small>
    </div>
</div>

</body>
</html>
