<?php
session_start();
include 'db.php';

if (isset($_POST['register'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
        if (mysqli_num_rows($check_email) > 0) {
            $error = "Email already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (full_name, email, password, mobile, address) 
                    VALUES ('$full_name', '$email', '$hashed_password', '$mobile', '$address')";
            
            if (mysqli_query($conn, $sql)) {
                $user_id = mysqli_insert_id($conn);
                // Generate Account Number: prefix 88 + User ID + Random 3 digits
                $account_number = "88" . str_pad($user_id, 4, "0", STR_PAD_LEFT) . rand(100, 999);
                
                $sql_acc = "INSERT INTO accounts (user_id, account_number, balance) VALUES ('$user_id', '$account_number', 0.00)";
                mysqli_query($conn, $sql_acc);
                
                $success = "Registration successful! Account No: <strong>$account_number</strong>. <a href='login.php'>Login here</a>";
            } else {
                $error = "Database Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Join Bank of Kalyani</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="brand">🏛️ BANK OF KALYANI</div>
    </header>

    <div class="form-container">
        <h2 style="text-align: center; color: var(--secondary); margin-bottom: 20px;">Create Account</h2>
        
        <?php if(isset($error)) echo "<div style='color:var(--danger); margin-bottom:15px;'>$error</div>"; ?>
        <?php if(isset($success)) echo "<div style='color:var(--success); margin-bottom:15px;'>$success</div>"; ?>

        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="full_name" required placeholder="Enter your full name">
            
            <label>Email Address</label>
            <input type="email" name="email" required placeholder="email@example.com">
            
            <label>Mobile Number</label>
            <input type="text" name="mobile" required placeholder="Phone number">
            
            <label>Address</label>
            <textarea name="address" required placeholder="Residential address"></textarea>
            
            <label>Password</label>
            <input type="password" name="password" required>
            
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required>
            
            <button type="submit" name="register" class="btn">Register Now</button>
        </form>
        <p style="text-align: center; margin-top: 20px;">Already have an account? <a href="login.php" style="color:var(--primary)">Login</a></p>
    </div>
</body>
</html>