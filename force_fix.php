<?php
include 'db.php';

// 1. Recreate the staff table correctly
mysqli_query($conn, "DROP TABLE IF EXISTS staff");
mysqli_query($conn, "CREATE TABLE staff (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255)
)");

// 2. Generate a fresh hash for the password 'staff123'
$pass = "staff123";
$hash = password_hash($pass, PASSWORD_DEFAULT);

// 3. Insert the user
$sql = "INSERT INTO staff (full_name, email, password) VALUES ('Staff Admin', 'staff@bank.com', '$hash')";

if(mysqli_query($conn, $sql)) {
    echo "<h1>Success!</h1>";
    echo "The staff table was recreated.<br>";
    echo "Login Email: <b>staff@bank.com</b><br>";
    echo "Login Password: <b>staff123</b><br>";
    echo "<a href='login.php'>Try Login Now</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>