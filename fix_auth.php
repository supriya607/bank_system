
<?php
include 'db.php';

// This script forces the correct password hash into the database
$password = "staff123"; 
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// 1. Fix Staff Account
mysqli_query($conn, "ALTER TABLE staff MODIFY COLUMN password VARCHAR(255)");
mysqli_query($conn, "DELETE FROM staff WHERE email = 'staff@bank.com'");
mysqli_query($conn, "INSERT INTO staff (full_name, email, password) VALUES ('Staff Member', 'staff@bank.com', '$hashed_password')");

// 2. Fix Manager Account
mysqli_query($conn, "ALTER TABLE managers MODIFY COLUMN password VARCHAR(255)");
mysqli_query($conn, "DELETE FROM managers WHERE email = 'manager@bank.com'");
mysqli_query($conn, "INSERT INTO managers (full_name, email, password) VALUES ('The Manager', 'manager@bank.com', '$hashed_password')");

echo "<h1>Database Repaired!</h1>";
echo "You can now login with:<br>Email: <b>staff@bank.com</b><br>Password: <b>staff123</b>";
?>