<?php
include 'db.php';
$new_hash = password_hash("manager123", PASSWORD_DEFAULT);
$update = mysqli_query($conn, "UPDATE managers SET password = '$new_hash' WHERE email = 'manager@bank.com'");

if($update) {
    echo "Manager password updated successfully! You can now log in.";
} else {
    echo "Error updating: " . mysqli_error($conn);
}
?>