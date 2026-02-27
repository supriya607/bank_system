<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$user_id = $_SESSION['user_id'];
$acc_res = mysqli_query($conn, "SELECT id, balance FROM accounts WHERE user_id = '$user_id'");
$acc = mysqli_fetch_assoc($acc_res);
$account_id = $acc['id'];
$current_balance = $acc['balance'];

if (isset($_POST['withdraw'])) {
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    
    if ($amount > $current_balance) {
        $error = "Insufficient balance. Available: ₹ " . number_format($current_balance, 2);
    } elseif ($amount <= 0) {
        $error = "Please enter a valid amount.";
    } else {
        mysqli_query($conn, "UPDATE accounts SET balance = balance - $amount WHERE id = '$account_id'");
        mysqli_query($conn, "INSERT INTO transactions (account_id, type, amount, description) VALUES ('$account_id', 'Withdrawal', '$amount', 'ATM Withdrawal')");
        $success = "Successfully withdrawn ₹ " . number_format($amount, 2);
        $current_balance -= $amount; // Update local display
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Withdraw Funds | Bank of Kalyani</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><div class="brand">🏛️ BANK OF KALYANI</div></header>
    <div class="form-container">
        <h2 style="color: var(--secondary); margin-bottom: 10px;">Withdraw Money</h2>
        <p style="margin-bottom: 20px; color: var(--text-light);">Available Balance: <strong>₹ <?php echo number_format($current_balance, 2); ?></strong></p>
        
        <?php if(isset($success)) echo "<div class='status-badge status-active' style='display:block; margin-bottom:15px; text-align:center;'>$success</div>"; ?>
        <?php if(isset($error)) echo "<div class='status-badge status-frozen' style='display:block; margin-bottom:15px; text-align:center;'>$error</div>"; ?>
        
        <form method="POST">
            <label>Amount to Withdraw (₹)</label>
            <input type="number" step="0.01" name="amount" required placeholder="Enter amount">
            <button type="submit" name="withdraw" class="btn">Confirm Withdrawal</button>
        </form>
        <p style="text-align: center; margin-top: 20px;"><a href="customer_dashboard.php" style="color:var(--text-light);">← Back to Dashboard</a></p>
    </div>
</body>
</html>