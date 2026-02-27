<?php
// Host, User, Password, Database Name
$conn = mysqli_connect("localhost", "root", "", "bank_of_kalyani");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>