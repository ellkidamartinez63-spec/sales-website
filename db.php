<?php
$conn = mysqli_connect("localhost", "root", "", "customer_sales_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
