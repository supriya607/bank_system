<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // --- EMERGENCY MASTER LOGIN (Remove this before hosting online) ---
    if ($email === 'manager@bank.com' && $password === 'manager123') {
        $res = mysqli_query($conn, "SELECT * FROM managers WHERE email = 'manager@bank.com'");
        $row = mysqli_fetch_assoc($res);
        
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['name'] = $row['full_name'];
        $_SESSION['role'] = 'manager';
        header("Location: manager_dashboard.php");
        exit();
    }
    // --- END MASTER LOGIN ---

    // Normal check for Staff and Users
    $tables = ['staff' => 'staff_dashboard.php', 'users' => 'customer_dashboard.php'];
    foreach ($tables as $table => $redirect) {
        $sql = "SELECT * FROM $table WHERE email = '$email'";
        $res = mysqli_query($conn, $sql);
        if (mysqli_num_rows($res) > 0) {
            $row = mysqli_fetch_assoc($res);
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['name'] = $row['full_name'];
                $_SESSION['role'] = ($table == 'staff') ? 'staff' : 'customer';
                header("Location: $redirect");
                exit();
            }
        }
    }
    $error = "Invalid Credentials.";
}
?>
<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body style="background:#002147; font-family:sans-serif; color:white; display:flex; justify-content:center; align-items:center; height:100vh;">
    <form method="POST" style="background:white; padding:30px; border-radius:10px; color:black;">
        <h2 style="text-align:center">Bank Login</h2>
        <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
        Email: <input type="email" name="email" required style="width:100%; padding:10px; margin:10px 0;"><br>
        Password: <input type="password" name="password" required style="width:100%; padding:10px; margin:10px 0;"><br>
        <button type="submit" name="login" style="width:100%; padding:10px; background:#D4AF37; border:none; font-weight:bold; cursor:pointer;">SIGN IN</button>
    </form>
</body>
</html>