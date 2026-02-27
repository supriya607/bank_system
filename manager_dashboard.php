<?php 
session_start(); 
include 'db.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'manager') {
    header("Location: login.php"); 
    exit(); 
}

// --- FETCH DATA ---

// 1. Bank Stats
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'] ?? 0;
$total_holdings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(balance) as total FROM accounts"))['total'] ?? 0;
$awaiting_loans = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM loans WHERE status = 'Forwarded'"))['total'] ?? 0;

// 2. Fetch Current FD/RD Rates
$rates_query = mysqli_query($conn, "SELECT * FROM interest_rates");
$rates = [];
while($r = mysqli_fetch_assoc($rates_query)) {
    $rates[$r['type']] = $r['rate'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manager Dashboard | Bank of Kalyani</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border-top: 5px solid #002147; }
        .rate-box { background: #f9f9f9; padding: 10px; border-radius: 5px; margin-top: 10px; border-left: 3px solid #D4AF37; }
        .btn-manage { display: block; margin-top: 15px; text-align: center; background: #D4AF37; color: #002147; padding: 8px; border-radius: 5px; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<header style="background:#002147; color:white; padding:15px; display:flex; justify-content:space-between;">
    <div class="brand">🏛️ BANK OF KALYANI</div>
    <div>Manager: <?php echo $_SESSION['name']; ?> | <a href="logout.php" style="color:white;">Logout</a></div>
</header>

<div class="container" style="padding:30px;">
    <h2>Executive Overview</h2>

    <div class="stats-grid">
        <div class="stat-card">
            <h4>Total Bank Holdings</h4>
            <div class="amount" style="font-size:24px; font-weight:bold; color:#002147;">₹ <?php echo number_format($total_holdings, 2); ?></div>
            <p>Customer Equity</p>
        </div>

        <div class="stat-card" style="border-top-color: #D4AF37;">
            <h4>Deposit Interest Rates</h4>
            <div class="rate-box">
                <strong>FD Rate:</strong> <?php echo isset($rates['FD']) ? $rates['FD'] : '0.00'; ?>%
            </div>
            <div class="rate-box">
                <strong>RD Rate:</strong> <?php echo isset($rates['RD']) ? $rates['RD'] : '0.00'; ?>%
            </div>
            <a href="manage_rates.php" class="btn-manage">Update Rates</a>
        </div>

        <div class="stat-card" style="border-top-color: #c0392b;">
            <h4>Loan Approvals</h4>
            <div class="amount" style="font-size:24px; font-weight:bold; color:#c0392b;"><?php echo $awaiting_loans; ?> Pending</div>
            <a href="manage_loans.php" class="btn-manage" style="background:#c0392b; color:white;">Review Loans</a>
        </div>

        <div class="stat-card">
            <h4>Active Users</h4>
            <div class="amount" style="font-size:24px; font-weight:bold;"><?php echo $total_users; ?> Members</div>
            <a href="manage_accounts.php" class="btn-manage">Manage Accounts</a>
        </div>
    </div>
</div>

</body>
</html>