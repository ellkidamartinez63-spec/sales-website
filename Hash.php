<?php
include "db.php";

$result = mysqli_query($conn, "SELECT id, password FROM users");

while ($row = mysqli_fetch_assoc($result)) {

    // Check if password is NOT hashed
    if (strlen($row['password']) < 60) {

        $hashed = password_hash($row['password'], PASSWORD_DEFAULT);

        mysqli_query(
            $conn,
            "UPDATE users SET password='$hashed' WHERE id=" . $row['id']
        );
    }
}

echo "Passwords hashed safely!";
?>
