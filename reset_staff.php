<?php
include 'db.php';

// 1. Fix the table structure (Crucial: Hash needs 255 characters)
mysqli_query($conn, "ALTER TABLE staff MODIFY COLUMN password VARCHAR(255)");

// 2. Generate a fresh hash for 'staff123'
$new_hash = password_hash("staff123", PASSWORD_DEFAULT);

// 3. Clear and Insert fresh staff
mysqli_query($conn, "TRUNCATE TABLE staff");
$sql = "INSERT INTO staff (full_name, email, password) VALUES ('Admin Staff', 'staff@bank.com', '$new_hash')";

if(mysqli_query($conn, $sql)) {
    echo "<h1>Database Updated Successfully!</h1>";
    echo "Email: <b>staff@bank.com</b><br>";
    echo "Password: <b>staff123</b><br>";
    echo "Stored Hash: <i>$new_hash</i><br><br>";
    echo "<a href='login.php'>Go to Login Page</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>