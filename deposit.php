<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$user_id = $_SESSION['user_id'];
$acc_res = mysqli_query($conn, "SELECT id FROM accounts WHERE user_id = '$user_id'");
$acc = mysqli_fetch_assoc($acc_res);
$account_id = $acc['id'];

if (isset($_POST['deposit'])) {
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    if ($amount > 0) {
        mysqli_query($conn, "UPDATE accounts SET balance = balance + $amount WHERE id = '$account_id'");
        mysqli_query($conn, "INSERT INTO transactions (account_id, type, amount, description) VALUES ('$account_id', 'Deposit', '$amount', 'Cash Deposit')");
        $success = "Successfully deposited ₹ " . number_format($amount, 2);
    } else {
        $error = "Invalid amount.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Deposit Funds | Bank of Kalyani</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><div class="brand">🏛️ BANK OF KALYANI</div></header>
    <div class="form-container">
        <h2 style="color: var(--secondary); margin-bottom: 20px;">Deposit Money</h2>
        <?php if(isset($success)) echo "<div class='status-badge status-active' style='display:block; margin-bottom:15px; text-align:center;'>$success</div>"; ?>
        <?php if(isset($error)) echo "<div class='status-badge status-frozen' style='display:block; margin-bottom:15px; text-align:center;'>$error</div>"; ?>
        
        <form method="POST">
            <label>Amount to Deposit (₹)</label>
            <input type="number" step="0.01" name="amount" required placeholder="Enter amount">
            <button type="submit" name="deposit" class="btn">Confirm Deposit</button>
        </form>
        <p style="text-align: center; margin-top: 20px;"><a href="customer_dashboard.php" style="color:var(--text-light);">← Back to Dashboard</a></p>
    </div>
</body>
</html>